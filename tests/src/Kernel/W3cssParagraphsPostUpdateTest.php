<?php

declare(strict_types=1);

namespace Drupal\Tests\w3css_paragraphs\Kernel;

use Drupal\Core\Config\FileStorage;
use Drupal\Core\Entity\Display\EntityFormDisplayInterface;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\KernelTests\KernelTestBase;
use Drupal\paragraphs\Entity\Paragraph;
use Drupal\paragraphs\Entity\ParagraphsType;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Runs each post-update function on a simulated 1.x or interim 2.0 state.
 *
 * No real 1.0.x database dump exists, so each test arranges the state the
 * function repairs, calls it, checks the repaired state and calls it again to
 * prove it is idempotent. It does not prove a real 1.0.x site upgrades.
 *
 * @group w3css_paragraphs
 */
#[RunTestsInSeparateProcesses]
#[Group('w3css_paragraphs')]
class W3cssParagraphsPostUpdateTest extends KernelTestBase {

  /**
   * The interim 2.0 development groups and their classes.
   */
  protected const INTERIM = [
    'group_w3css_display_colors' => 'w3css-display-colors',
    'group_w3css_display_border' => 'w3css-display-border',
    'group_w3css_display_spacing' => 'w3css-display-spacing',
    'group_w3css_display_size' => 'w3css-display-size',
    'group_w3css_display_advanced' => 'w3css-display-advanced',
  ];

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'file',
    'image',
    'link',
    'media',
    'options',
    'text',
    'filter',
    'views',
    'node',
    'block',
    'entity_reference_revisions',
    'paragraphs',
    'field_group',
  ];

  /**
   * Installs the parent module on a fresh site and loads its post updates.
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installEntitySchema('user');
    $this->installEntitySchema('file');
    $this->installEntitySchema('media');
    $this->installEntitySchema('node');
    $this->installEntitySchema('paragraph');
    $this->installSchema('file', ['file_usage']);
    $this->installSchema('user', ['users_data']);
    $this->installSchema('node', ['node_access']);
    $this->installConfig(['system', 'field', 'filter', 'node']);
    $this->container->get('module_installer')->install(['w3css_paragraphs']);
    $this->loadPostUpdate('w3css_paragraphs');
  }

  /**
   * Includes a module's post_update file (not autoloaded in Kernel tests).
   */
  protected function loadPostUpdate(string $module): void {
    $path = $this->container->get('extension.list.module')->getPath($module);
    require_once $this->root . '/' . $path . '/' . $module . '.post_update.php';
  }

  /**
   * Loads a form display fresh from storage.
   */
  protected function formDisplay(string $bundle): EntityFormDisplayInterface {
    $storage = $this->container->get('entity_type.manager')->getStorage('entity_form_display');
    $storage->resetCache();
    return $storage->load('paragraph.' . $bundle . '.default');
  }

  /**
   * Lists the groups under a parent, at any depth.
   *
   * @param array<string, array<string, mixed>> $groups
   *   All groups, keyed by name.
   * @param string $parent
   *   The parent group name.
   *
   * @return array<string, array<string, mixed>>
   *   Groups keyed by name.
   */
  protected function descendants(array $groups, string $parent): array {
    $found = [];
    $queue = [$parent];
    while ($queue) {
      $current = array_shift($queue);
      foreach ($groups as $name => $group) {
        if (($group['parent_name'] ?? '') === $current && !isset($found[$name])) {
          $found[$name] = $group;
          $queue[] = $name;
        }
      }
    }
    return $found;
  }

  /**
   * Lists the widgets inside a tab, at any depth, sorted.
   *
   * @param array<string, array<string, mixed>> $groups
   *   All groups, keyed by name.
   * @param string $tab
   *   The tab group name.
   *
   * @return list<string>
   *   Field names.
   */
  protected function tabFields(array $groups, string $tab): array {
    $fields = [];
    foreach ([$tab => $groups[$tab]] + $this->descendants($groups, $tab) as $group) {
      foreach ($group['children'] as $child) {
        if (!isset($groups[$child])) {
          $fields[] = $child;
        }
      }
    }
    sort($fields);
    return $fields;
  }

  /**
   * Reads the shipped field groups of a parent-module paragraph form.
   *
   * @return array<string, array<string, mixed>>
   *   Groups keyed by name.
   */
  protected function shippedGroups(string $bundle): array {
    $files = new FileStorage($this->root . '/' . $this->container->get('extension.list.module')->getPath('w3css_paragraphs') . '/config/optional');
    return $files->read('core.entity_form_display.paragraph.' . $bundle . '.default')['third_party_settings']['field_group'];
  }

  /**
   * Rewrites a form display's field groups.
   *
   * @param string $bundle
   *   The paragraph bundle.
   * @param array<string, array<string, mixed>> $groups
   *   The groups to write, keyed by name.
   */
  protected function writeGroups(string $bundle, array $groups): void {
    $display = $this->formDisplay($bundle);
    foreach ($display->getThirdPartySettings('field_group') as $name => $unused) {
      $display->unsetThirdPartySetting('field_group', $name);
    }
    foreach ($groups as $name => $group) {
      $display->setThirdPartySetting('field_group', $name, $group);
    }
    $display->save();
  }

  /**
   * Builds the 1.x layout: the Display tab lists its fields, no subgroups.
   *
   * @return array<string, array<string, mixed>>
   *   Groups keyed by name.
   */
  protected function legacyGroups(string $bundle): array {
    $shipped = $this->shippedGroups($bundle);
    $tab = 'w3css_tab_display';
    $legacy = array_diff_key($shipped, $this->descendants($shipped, $tab));
    $legacy[$tab]['children'] = $this->tabFields($shipped, $tab);
    return $legacy;
  }

  /**
   * Builds the interim 2.0 development layout of a bundle's Display tab.
   *
   * @return array<string, array<string, mixed>>
   *   Groups keyed by name.
   */
  protected function interimGroups(string $bundle, bool $dropOneField = FALSE): array {
    $shipped = $this->shippedGroups($bundle);
    $tab = 'w3css_tab_display';
    $fields = $this->tabFields($shipped, $tab);
    if ($dropOneField) {
      array_pop($fields);
    }
    $groups = array_diff_key($shipped, $this->descendants($shipped, $tab));
    $template = $shipped['group_w3css_display_background'];
    $groups[$tab]['children'] = array_keys(self::INTERIM);
    foreach (self::INTERIM as $name => $class) {
      $group = $template;
      $group['label'] = $name;
      $group['parent_name'] = $tab;
      $group['format_settings']['classes'] = $class;
      $group['children'] = $name === 'group_w3css_display_colors' ? $fields : [];
      $groups[$name] = $group;
    }
    return $groups;
  }

  /**
   * Organizes unmodified 1.x forms once and leaves customized ones alone.
   */
  public function testOrganizeDisplayGroups(): void {
    $this->writeGroups('w3css_simple', $this->legacyGroups('w3css_simple'));
    $customized = $this->legacyGroups('w3css_image');
    $customized['w3css_tab_display']['label'] = 'Looks';
    $this->writeGroups('w3css_image', $customized);

    $first = w3css_paragraphs_post_update_organize_display_groups();
    $this->assertStringContainsString('Organized 1 paragraph forms', $first);
    $this->assertStringContainsString('paragraph.w3css_image.default', $first);

    $shipped = $this->shippedGroups('w3css_simple');
    $current = $this->formDisplay('w3css_simple')->getThirdPartySettings('field_group');
    foreach ($this->descendants($shipped, 'w3css_tab_display') as $name => $group) {
      $this->assertEquals($group, $current[$name], "Subgroup $name is as shipped.");
    }
    $this->assertSame($shipped['w3css_tab_display']['children'], $current['w3css_tab_display']['children']);
    $this->assertSame($this->tabFields($shipped, 'w3css_tab_display'), $this->tabFields($current, 'w3css_tab_display'), 'No widget left or lost.');
    $this->assertSame($customized, $this->formDisplay('w3css_image')->getThirdPartySettings('field_group'), 'A customized form is untouched.');

    // Idempotent: the organized form is not touched again.
    $this->assertSame($current, $this->formDisplay('w3css_simple')->getThirdPartySettings('field_group'));
    $second = w3css_paragraphs_post_update_organize_display_groups();
    $this->assertStringContainsString('Organized 0 paragraph forms', $second);
    $this->assertSame($current, $this->formDisplay('w3css_simple')->getThirdPartySettings('field_group'));
  }

  /**
   * Generates the CSS file of an existing paragraph, in batches, once.
   */
  public function testGenerateCss(): void {
    $paragraph = Paragraph::create([
      'type' => 'w3css_simple',
      'w3css_display_bg_color' => 'w3-244-67-54',
      'w3css_display_opacity' => '50',
    ]);
    $paragraph->save();
    // The files directory is virtual in Kernel tests, which glob() cannot read.
    $dir = 'public://w3css_paragraphs';
    $names = static fn(): array => array_values(array_diff(is_dir($dir) ? (array) scandir($dir) : [], ['.', '..']));
    $this->assertCount(1, $names(), 'Control: saving the paragraph wrote its file.');
    // 1.x never wrote files: remove what saving wrote.
    foreach ($names() as $name) {
      unlink($dir . '/' . $name);
    }
    $this->assertSame([], $names());
    // The file manager remembers one request: start a fresh one, as an update
    // run does.
    $this->container->get('kernel')->rebuildContainer();
    $this->container = \Drupal::getContainer();

    $sandbox = [];
    $message = '';
    for ($i = 0; $i < 20 && ($sandbox['#finished'] ?? 0) < 1; $i++) {
      $message = w3css_paragraphs_post_update_generate_css($sandbox);
    }
    $this->assertSame(1, $sandbox['#finished']);
    $this->assertSame(0, $sandbox['failed']);
    $this->assertStringContainsString('Processed 1 entities', $message);
    $files = $names();
    $this->assertCount(1, $files);
    $this->assertStringStartsWith('paragraph-w3css-simple-' . $paragraph->id() . '.', $files[0]);
    $css = file_get_contents($dir . '/' . $files[0]);
    $this->assertSame('#w3css-paragraph-w3css-simple-' . $paragraph->id() . "{background-color:rgba(244,67,54,0.50);}\n", $css);

    // Idempotent: a second run leaves the same file with the same content.
    $this->container->get('kernel')->rebuildContainer();
    $this->container = \Drupal::getContainer();
    $sandbox = [];
    for ($i = 0; $i < 20 && ($sandbox['#finished'] ?? 0) < 1; $i++) {
      w3css_paragraphs_post_update_generate_css($sandbox);
    }
    $this->assertSame($files, $names());
    $this->assertSame($css, file_get_contents($dir . '/' . $files[0]));
  }

  /**
   * Regroups the interim 2.0 layout and leaves a customized form alone.
   */
  public function testRegroupDisplayTab(): void {
    $this->writeGroups('w3css_simple', $this->interimGroups('w3css_simple'));
    $customized = $this->interimGroups('w3css_image', TRUE);
    $this->writeGroups('w3css_image', $customized);
    $this->assertSame([], array_diff_key(self::INTERIM, $this->formDisplay('w3css_simple')->getThirdPartySettings('field_group')), 'Control: the interim layout is stored.');

    $first = w3css_paragraphs_post_update_regroup_display_tab();
    $this->assertStringContainsString('Regrouped the Display tab of 1 paragraph forms', $first);
    $this->assertStringContainsString('paragraph.w3css_image.default', $first);

    $shipped = $this->shippedGroups('w3css_simple');
    $current = $this->formDisplay('w3css_simple')->getThirdPartySettings('field_group');
    // Border and Advanced keep their names in the shipped layout, so only the
    // names the shipped layout dropped must be gone.
    $gone = array_diff_key(self::INTERIM, $shipped);
    $this->assertNotEmpty($gone);
    $this->assertSame([], array_intersect_key($gone, $current), 'Interim groups are gone.');
    foreach ($this->descendants($shipped, 'w3css_tab_display') as $name => $group) {
      $this->assertEquals($group, $current[$name], "Subgroup $name is as shipped.");
    }
    $this->assertSame($shipped['w3css_tab_display']['children'], $current['w3css_tab_display']['children']);
    $this->assertSame($this->tabFields($shipped, 'w3css_tab_display'), $this->tabFields($current, 'w3css_tab_display'));
    $this->assertSame($customized, $this->formDisplay('w3css_image')->getThirdPartySettings('field_group'), 'A customized form is untouched.');

    // Idempotent.
    $second = w3css_paragraphs_post_update_regroup_display_tab();
    $this->assertStringContainsString('Regrouped the Display tab of 0 paragraph forms', $second);
    $this->assertSame($current, $this->formDisplay('w3css_simple')->getThirdPartySettings('field_group'));
  }

  /**
   * Closes the open Display tab groups and no other group.
   */
  public function testCloseDisplayGroups(): void {
    $display = $this->formDisplay('w3css_simple');
    $groups = $display->getThirdPartySettings('field_group');
    $opened = [];
    foreach ($groups as $name => $group) {
      if (($group['format_type'] ?? '') === 'details' && str_contains($group['format_settings']['classes'] ?? '', 'w3css-display')) {
        $group['format_settings']['open'] = TRUE;
        $display->setThirdPartySetting('field_group', $name, $group);
        $opened[] = $name;
      }
    }
    // A details group that is not a Display tab group stays as the site set it.
    $other = $groups['group_w3css_display_background'];
    $other['format_settings']['classes'] = 'site-own-group';
    $other['format_settings']['open'] = TRUE;
    $other['children'] = [];
    $display->setThirdPartySetting('field_group', 'group_site_own', $other);
    $display->save();
    $this->assertNotEmpty($opened);

    $first = w3css_paragraphs_post_update_close_display_groups();
    $this->assertStringContainsString('Closed ' . count($opened) . ' Display tab groups', $first);
    $current = $this->formDisplay('w3css_simple')->getThirdPartySettings('field_group');
    foreach ($opened as $name) {
      $this->assertFalse($current[$name]['format_settings']['open'], "$name is closed.");
    }
    $this->assertTrue($current['group_site_own']['format_settings']['open'], 'A non-Display group is untouched.');

    // Idempotent.
    $this->assertStringContainsString('Closed 0 Display tab groups', w3css_paragraphs_post_update_close_display_groups());
    $this->assertSame($current, $this->formDisplay('w3css_simple')->getThirdPartySettings('field_group'));
  }

  /**
   * Sets the logo icon on a type that has none, and leaves other icons alone.
   */
  public function testBundleTypeIcons(): void {
    $storage = $this->container->get('entity_type.manager')->getStorage('paragraphs_type');
    $shipped = (new FileStorage($this->root . '/' . $this->container->get('extension.list.module')->getPath('w3css_paragraphs') . '/config/optional'))->read('paragraphs.paragraphs_type.w3css_simple');
    $this->assertNotEmpty($shipped['icon_uuid'], 'The shipped type carries an icon uuid.');

    $simple = ParagraphsType::load('w3css_simple');
    $simple->set('icon_uuid', NULL);
    $simple->set('icon_default', NULL);
    $simple->save();
    $this->assertEmpty(ParagraphsType::load('w3css_simple')->get('icon_uuid'));

    // A type with its own icon keeps it.
    $image = ParagraphsType::load('w3css_image');
    $image->set('icon_uuid', NULL);
    $image->set('icon_default', NULL);
    $image->save();
    $image = ParagraphsType::load('w3css_image');
    $image->set('icon_uuid', 'aaaaaaaa-bbbb-4ccc-8ddd-eeeeeeeeeeee');
    $image->save();

    $first = w3css_paragraphs_post_update_bundle_type_icons();
    $this->assertStringContainsString('Set the logo icon on:', $first);
    $this->assertStringContainsString('w3css_simple', $first);
    $this->assertStringNotContainsString('w3css_image', $first);
    $storage->resetCache();
    $this->assertNotEmpty(ParagraphsType::load('w3css_simple')->get('icon_uuid'));
    $this->assertSame($shipped['icon_default'], ParagraphsType::load('w3css_simple')->get('icon_default'));
    $iconAfterFirst = ParagraphsType::load('w3css_simple')->get('icon_uuid');
    $this->assertSame('aaaaaaaa-bbbb-4ccc-8ddd-eeeeeeeeeeee', ParagraphsType::load('w3css_image')->get('icon_uuid'));

    // Idempotent.
    $this->assertSame('No paragraph type needed an icon.', w3css_paragraphs_post_update_bundle_type_icons());
    $storage->resetCache();
    $this->assertSame($iconAfterFirst, ParagraphsType::load('w3css_simple')->get('icon_uuid'));
  }

  /**
   * Uninstalls the obsolete Menu module and keeps its paragraph type.
   */
  public function testUninstallMenuModule(): void {
    // The installer refuses an obsolete module, so a 1.x site is simulated:
    // the module is listed as installed and enabled in the kernel.
    $extensions = $this->config('core.extension');
    $modules = $extensions->get('module');
    $modules['w3css_paragraphs_menu'] = 0;
    $extensions->set('module', $modules)->save();
    $this->enableModules(['w3css_paragraphs_menu']);
    ParagraphsType::create(['id' => 'w3css_menu', 'label' => 'Menu'])->save();
    $this->assertTrue($this->container->get('module_handler')->moduleExists('w3css_paragraphs_menu'));

    $first = w3css_paragraphs_post_update_uninstall_menu_module();
    $this->assertSame('Uninstalled the removed W3CSS Paragraphs Menu module.', $first);
    $this->assertFalse(\Drupal::moduleHandler()->moduleExists('w3css_paragraphs_menu'));
    $this->assertNotNull(ParagraphsType::load('w3css_menu'), 'Site config of the Menu type stays.');

    // Idempotent.
    $this->assertSame('W3CSS Paragraphs Menu was not enabled.', w3css_paragraphs_post_update_uninstall_menu_module());
    $this->assertNotNull(ParagraphsType::load('w3css_menu'));
  }

  /**
   * Moves the contact_formatter components to the module's own formatter.
   */
  public function testContactFormOwnFormatter(): void {
    $this->container->get('module_installer')->install(['contact', 'w3css_paragraphs_contact_form']);
    $this->loadPostUpdate('w3css_paragraphs_contact_form');

    // 1.x state, written to storage: the old formatter's module is absent.
    $name = 'core.entity_view_display.paragraph.w3css_contact.default';
    $config = $this->container->get('config.storage');
    $data = $config->read($name);
    $this->assertSame('w3css_contact_form', $data['content']['w3css_content_contact']['type'] ?? NULL, 'Control: the shipped display uses the new formatter.');
    $titleBefore = $data['content']['w3css_content_title'] ?? NULL;
    $data['content']['w3css_content_contact']['type'] = 'contact_field_formatter';
    $data['content']['w3css_content_contact']['settings'] = ['legacy' => 'x'];
    $config->write($name, $data);
    $this->container->get('config.factory')->reset($name);
    $this->container->get('entity_type.manager')->getStorage('entity_view_display')->resetCache();

    $first = w3css_paragraphs_contact_form_post_update_own_formatter();
    $this->assertSame('Contact form formatter switched on 1 paragraph displays.', $first);
    $after = $config->read($name);
    $this->assertSame('w3css_contact_form', $after['content']['w3css_content_contact']['type']);
    $this->assertSame([], $after['content']['w3css_content_contact']['settings']);
    // Key order of a stored component differs between core versions.
    $this->assertEquals($titleBefore, $after['content']['w3css_content_title'] ?? NULL, 'Other components are untouched.');

    // Idempotent.
    $this->assertSame('Contact form formatter switched on 0 paragraph displays.', w3css_paragraphs_contact_form_post_update_own_formatter());
    $this->assertSame($after, $config->read($name));
  }

  /**
   * Restores the custom block field on displays that lack it, once.
   */
  public function testCustomBlockRestoreBlockField(): void {
    $this->container->get('module_installer')->install(['block_content', 'w3css_paragraphs_custom_block']);
    $this->loadPostUpdate('w3css_paragraphs_custom_block');
    $field = 'w3css_content_custom_block';
    $manager = $this->container->get('entity_type.manager');

    // 1.x state: no field, no storage, no component, no group child.
    FieldConfig::loadByName('paragraph', 'w3css_custom_block', $field)->delete();
    $this->assertNull(FieldStorageConfig::loadByName('paragraph', $field), 'Control: the storage went with the last field.');
    $form = $this->formDisplay('w3css_custom_block');
    $form->removeComponent($field);
    // A removed component is listed as hidden, and a hidden field stays hidden.
    $hidden = $form->get('hidden');
    unset($hidden[$field]);
    $form->set('hidden', $hidden);
    foreach ($form->getThirdPartySettings('field_group') as $name => $group) {
      if (in_array($field, $group['children'] ?? [], TRUE)) {
        $group['children'] = array_values(array_diff($group['children'], [$field]));
        $form->setThirdPartySetting('field_group', $name, $group);
      }
    }
    $form->save();
    $view = $manager->getStorage('entity_view_display')->load('paragraph.w3css_custom_block.default');
    $view->removeComponent($field);
    $view->save();
    $this->assertNull($this->formDisplay('w3css_custom_block')->getComponent($field));

    $first = w3css_paragraphs_custom_block_post_update_restore_block_field();
    // The view display keeps the field hidden, as the site had it.
    $this->assertSame('Checked the custom block field; added it to 1 existing displays.', $first);
    $this->assertNotNull(FieldStorageConfig::loadByName('paragraph', $field));
    $this->assertNotNull(FieldConfig::loadByName('paragraph', 'w3css_custom_block', $field));
    $form = $this->formDisplay('w3css_custom_block');
    $this->assertNotNull($form->getComponent($field));
    $inGroup = array_filter($form->getThirdPartySettings('field_group'), static fn(array $group): bool => in_array($field, $group['children'] ?? [], TRUE));
    $this->assertNotEmpty($inGroup, 'The widget is back in its form group.');
    $manager->getStorage('entity_view_display')->resetCache();
    $view = $manager->getStorage('entity_view_display')->load('paragraph.w3css_custom_block.default');
    $this->assertNull($view->getComponent($field), 'A hidden field stays hidden.');
    $this->assertArrayHasKey($field, $view->get('hidden'));

    // Idempotent.
    $groups = $form->getThirdPartySettings('field_group');
    $this->assertSame('Checked the custom block field; added it to 0 existing displays.', w3css_paragraphs_custom_block_post_update_restore_block_field());
    $this->assertSame($groups, $this->formDisplay('w3css_custom_block')->getThirdPartySettings('field_group'));
  }

  /**
   * Leaves a display that already places the custom block field as it is.
   */
  public function testCustomBlockKeepsExistingDisplays(): void {
    $this->container->get('module_installer')->install(['block_content', 'w3css_paragraphs_custom_block']);
    $this->loadPostUpdate('w3css_paragraphs_custom_block');
    $field = 'w3css_content_custom_block';
    $manager = $this->container->get('entity_type.manager');

    // The site moved and re-configured the widget and the formatter.
    $form = $this->formDisplay('w3css_custom_block');
    $component = $form->getComponent($field);
    $this->assertNotNull($component, 'Control: the shipped form display places the field.');
    $component['weight'] = 77;
    $form->setComponent($field, $component);
    $form->save();
    $viewStorage = $manager->getStorage('entity_view_display');
    $view = $viewStorage->load('paragraph.w3css_custom_block.default');
    $component = $view->getComponent($field);
    $this->assertNotNull($component, 'Control: the shipped view display places the field.');
    $component['weight'] = 88;
    $view->setComponent($field, $component);
    $view->save();

    $config = $this->container->get('config.storage');
    $names = [
      'core.entity_form_display.paragraph.w3css_custom_block.default',
      'core.entity_view_display.paragraph.w3css_custom_block.default',
    ];
    $before = [];
    foreach ($names as $name) {
      $before[$name] = $config->read($name);
    }
    $this->assertSame(77, $before[$names[0]]['content'][$field]['weight'], 'Control: the site setting is stored.');
    $this->assertSame(88, $before[$names[1]]['content'][$field]['weight'], 'Control: the site setting is stored.');

    $this->assertSame('Checked the custom block field; added it to 0 existing displays.', w3css_paragraphs_custom_block_post_update_restore_block_field());
    foreach ($names as $name) {
      $this->assertSame($before[$name], $config->read($name), "$name is exactly as the site set it.");
    }
  }

  /**
   * Creates a missing display with the field from the optional config.
   */
  public function testCustomBlockCreatesMissingDisplays(): void {
    $this->container->get('module_installer')->install(['block_content', 'w3css_paragraphs_custom_block']);
    $this->loadPostUpdate('w3css_paragraphs_custom_block');
    $field = 'w3css_content_custom_block';
    $manager = $this->container->get('entity_type.manager');
    $files = new FileStorage($this->root . '/' . $this->container->get('extension.list.module')->getPath('w3css_paragraphs_custom_block') . '/config/optional');

    // A site that never had either display for this type.
    foreach (['entity_form_display', 'entity_view_display'] as $type) {
      $manager->getStorage($type)->load('paragraph.w3css_custom_block.default')->delete();
      $manager->getStorage($type)->resetCache();
      $this->assertNull($manager->getStorage($type)->load('paragraph.w3css_custom_block.default'), 'Control: the display is gone.');
    }

    // The helper creates them from the shipped YAML, so none is "added to".
    $this->assertSame('Checked the custom block field; added it to 0 existing displays.', w3css_paragraphs_custom_block_post_update_restore_block_field());
    foreach (['entity_form_display' => 'form', 'entity_view_display' => 'view'] as $type => $kind) {
      $manager->getStorage($type)->resetCache();
      $display = $manager->getStorage($type)->load('paragraph.w3css_custom_block.default');
      $this->assertNotNull($display, "The $kind display is created.");
      $shipped = $files->read('core.entity_' . $kind . '_display.paragraph.w3css_custom_block.default');
      $this->assertEquals($shipped['content'][$field], $display->getComponent($field), "The $kind display carries the field as shipped.");
    }
    $inGroup = array_filter($this->formDisplay('w3css_custom_block')->getThirdPartySettings('field_group'), static fn(array $group): bool => in_array($field, $group['children'] ?? [], TRUE));
    $this->assertNotEmpty($inGroup, 'The widget is in its form group.');
  }

}
