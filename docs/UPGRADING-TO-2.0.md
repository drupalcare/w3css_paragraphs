# Upgrading W3CSS Paragraphs from 1.0.20 to 2.0

Every command in this guide, in the order you run it, is also listed on one page: `docs/COMMANDS.md`.

This guide covers every change between W3CSS Paragraphs 1.0.20 (the last 1.x release) and 2.0, and every step a site owner or theme author has to take. It is long on purpose: read the sections that apply to your site and skip the rest. A complete, automatically generated list of every changed file, setting, class and library is in `docs/UPGRADE-1.0.20-TO-2.0.0.md`. This guide does not repeat it. The documentation for the module is at https://docs.flashwebcenter.com/w3css-paragraphs.

## Who should read this

- You run a site on W3CSS Paragraphs 1.0.20 and want to move to 2.0: read the whole guide once, then follow "Update steps" and "Steps you must do by hand".
- Your theme copies one of the module's templates, or your own CSS or JavaScript targets the module's classes, libraries or behaviors: read "Templates", "CSS classes" and "JavaScript and libraries".
- You used the Menu paragraph type: read "The Menu paragraph type".
- You install 2.0 on a new site: nothing here applies. A fresh install starts on the 2.0 names.

<!-- Sources: w3css_paragraphs/composer.json -->

## Before you start

1. **Back up the database and the files folder.** The updates change stored configuration (form displays, paragraph types, one settings value) and regenerate CSS files for your content.
2. **Check your core version.** 2.0 requires Drupal 11.3 or later. The main module and every sub-module state `core_version_requirement: ^11.3 || ^12` in their info files, and `composer.json` requires PHP 8.3 or later. Update Drupal core to 11.3 or later before you update W3CSS Paragraphs.
3. **Check your required modules.** 2.0 requires Paragraphs 1.17 or later, Entity Reference Revisions 1.12 or later and Field Group 3.6 or later (version 4 is also accepted), as stated in `composer.json`. Composer installs these for you.
4. **If you use the W3CSS Theme, update it to 3.0 in the same step.** See "Update steps".
5. **If your site uses Contact Formatter, keep it in your codebase for now.** Do not remove it before you run the database updates. After the updates, the module's own formatter takes over (see "Contact forms").
6. **If your site has Menu paragraphs, keep the Menu Reference Render module installed.** See "The Menu paragraph type".
7. **Try the update on a copy of the site first** if you have one.

<!-- Sources: w3css_paragraphs/w3css_paragraphs.info.yml:5-6; w3css_paragraphs/composer.json require section; modules/*/*.info.yml core_version_requirement -->

## Update steps

1. Update the code with Composer. If you use the W3CSS Theme, update both packages in one command:

   `composer require "drupal/d8w3css:^3.0" "drupal/w3css_paragraphs:^2.0" -W`

   W3CSS Paragraphs 2.0 does not install next to W3CSS Theme below 3.0, and W3CSS Theme 3.0 does not install next to W3CSS Paragraphs below 2.0 (each package lists the other in its `conflict` section). Updating one at a time makes Composer refuse. If you use a W3CSS sub-theme (Amun, Amunet or Anhur), add its 3.0 release to the same command. A site that uses W3CSS Paragraphs with a different theme is not affected by the theme conflict: run `composer require "drupal/w3css_paragraphs:^2.0" -W`.
2. Run the database updates: `drush updb`. Do this before anything else.
3. Clear the caches: `drush cr`.
4. Read the messages that `drush updb` printed. Each update reports what it did.
5. Continue with the sections for your site, then the checks at the end.

### What runs automatically

Drupal runs update functions first, then post-update functions. It runs post-update functions in alphabetical order of their names, so the order below is not the order of the file. The ones below apply to a 1.0.20 site.

**Update functions** (they run first):

1. `w3css_paragraphs_update_9005()` (`w3css_paragraphs.install:292`). Adds the setting for the heading level of paragraph titles, with the value `h3`. It sets the value only when none is stored yet, so your pages keep printing the `h3` they print today. You can change the level later at Configuration, Content authoring, W3CSS Paragraphs (`/admin/config/content/w3css-paragraphs`; route in `w3css_paragraphs.routing.yml`).
2. `w3css_paragraphs_3d_carousel_update_9005()` (`modules/w3css_paragraphs_3d_carousel/w3css_paragraphs_3d_carousel.install:238`). Only if the 3D Carousel sub-module is installed. Corrects a stored empty value in the carousel body field settings so the configuration matches its schema. A value you set yourself is left alone.
3. `w3css_paragraphs_custom_block_update_9001()` (`modules/w3css_paragraphs_custom_block/w3css_paragraphs_custom_block.install:13`). Only if the Custom Block sub-module is installed. Installs Drupal core's Block Content module when it is missing, because 2.0 declares it as a dependency of that sub-module.

**Post-update functions** (in the order Drupal runs them, which is alphabetical by function name):

4. `w3css_paragraphs_contact_form_post_update_own_formatter()` (`modules/w3css_paragraphs_contact_form/w3css_paragraphs_contact_form.post_update.php:13`). Only if the Contact Form sub-module is installed. Switches every paragraph display that uses the Contact Formatter module's formatter to the module's own formatter. See "Contact forms".
5. `w3css_paragraphs_custom_block_post_update_restore_block_field()` (`modules/w3css_paragraphs_custom_block/w3css_paragraphs_custom_block.post_update.php:17`). Only if the Custom Block sub-module is installed. Adds the custom block field to the paragraph's form and view displays where it is missing. A field you hid, and a component you placed, stay as you set them.
6. `w3css_paragraphs_post_update_bundle_type_icons()` (`:391`). Sets the product logo as the icon of each shipped paragraph type that has no icon. A type that already has an icon is left alone.
7. `w3css_paragraphs_post_update_close_display_groups()` (`:360`). Closes the Display tab groups by default, so an editor opens only the group being changed.
8. `w3css_paragraphs_post_update_generate_css()` (`:200`). Runs in batches. Creates the generated CSS files for your existing paragraphs and content items, 50 at a time. If one item fails, the run continues and the message tells you how many failed. Until a file exists for an item, the page keeps the look it had through a style element in the page head, so a failure costs no colors. On a large site this step takes the longest.
9. `w3css_paragraphs_post_update_organize_display_groups()` (`:139`). Organizes the Display tab of each paragraph form into groups. Only field groups move: no widget, field or stored value changes. A form you changed is left alone, and the update names it in its message and in the log.
10. `w3css_paragraphs_post_update_regroup_display_tab()` (`:276`). Regroups the Display tab into Background, Text, Border and Spacing groups. It matters only for sites that ran an early 2.0 development build; for a 1.0.20 site it finds nothing to do. A form you changed is left alone and named.
11. `w3css_paragraphs_post_update_uninstall_menu_module()` (`:426-437`). Uninstalls the W3CSS Paragraphs Menu module if it is enabled. See "The Menu paragraph type".

Every function checks what is already in place before it changes anything, so a second `drush updb` changes nothing further.

**Ultimate Cron.** If the Ultimate Cron module is installed, you will see a new configuration file after the update, `ultimate_cron.job.w3css_paragraphs_cron`, if you export configuration. It is the cron job that Ultimate Cron creates for the module's cron hook. That hook checks whether the generated CSS folder has been emptied (for example by a wiped public files folder or a restore without it) and, if so, clears the page cache so pages carry their CSS again. Nothing needs doing. Export the new configuration with the rest of your changes, or leave it.

**Sites that also have Solo.** If the site also has Solo installed, the same `drush updb` runs Solo's own updates, including the installation of Solo Utilities and the move of the Solo settings. Read the Solo guide as well: https://docs.flashwebcenter.com/solo/upgrading-from-solo-1.

**Custom code and the W3CSS Theme.** If your own module or theme writes W3CSS Theme settings under the old 2.x names, it will write them back after the update and the theme settings page will show the old-names notice. Change that code to the new names; the table is in "Settings renamed" in the W3CSS Theme guide (`UPGRADING-TO-3.0.md` in the theme).

<!-- Sources: src/Hook/W3cssDynamicCssHooks.php:48-67 (hook_cron); ultimate_cron CronJobDiscovery.php discoverCronJobs and getModuleHooks (job id {module}_cron); w3css_paragraphs.install:292-300; w3css_paragraphs_3d_carousel.install:238-258; w3css_paragraphs_custom_block.install:13-19; w3css_paragraphs.post_update.php:139, 200-271, 276, 360, 391, 426-437; custom_block.post_update.php:17-67; contact_form.post_update.php:13-36; w3css_paragraphs.routing.yml. Order: alphabetical by function name, core/lib/Drupal/Core/Update/UpdateRegistry.php:118 -->

## The Menu paragraph type

The Menu paragraph type is no longer part of W3CSS Paragraphs. Your existing Menu paragraphs stay and keep working.

What the update does: it uninstalls the W3CSS Paragraphs Menu module (`w3css_paragraphs_post_update_uninstall_menu_module()`, `w3css_paragraphs.post_update.php:426-437`). That module is an empty, hidden stub in 2.0 (`modules/w3css_paragraphs_menu/w3css_paragraphs_menu.info.yml`, `lifecycle: obsolete`) that exists only so a site that had it enabled can run the update. The Menu paragraph type, its fields, its form and view displays and all your Menu paragraphs are site configuration and content with no dependency on that module, so they stay. What you lose is the module's help page.

What you must do: **keep the Menu Reference Render module installed.** Your Menu paragraphs show their menu through its formatter, and W3CSS Paragraphs 2.0 no longer requires or installs it. If you uninstall it, your Menu paragraphs stop showing their menus.

You can keep the Menu paragraphs as they are, or replace them with a menu block in the Block layout. Nothing forces you to.

<!-- Sources: w3css_paragraphs.post_update.php:426-437; modules/w3css_paragraphs_menu/w3css_paragraphs_menu.info.yml -->

## Contact forms

W3CSS Paragraphs 1.0.20 depended on the Contact Formatter module to show a contact form in a Contact Form paragraph. The Contact Formatter module has no release for Drupal 11.3 or later, so 2.0 provides its own formatter, `w3css_contact_form`, and no longer depends on Contact Formatter.

- The update switches your paragraph displays to the new formatter and keeps the form you have (`contact_form.post_update.php:13-36`). The new formatter's settings start empty.
- **Order of operations:** keep Contact Formatter in your codebase while you run `drush updb`, so the update can read your old displays. When the update has finished and you have checked that your contact paragraphs show their forms, uninstall Contact Formatter and remove it with Composer.
- If your site does not use the Contact Form sub-module, nothing here applies.

<!-- Sources: contact_form.post_update.php:10-36 -->

## Templates

If your theme does not copy any W3CSS Paragraphs template, skip this section.

Most paragraph templates now extend one shared template, `templates/w3css-paragraph-base.html.twig`, and fill its blocks. The shared template is new in 2.0, and the other paragraph templates became much shorter. The templates that changed are:

- In the main module: `paragraph--default.html.twig`, `paragraph--w3css-simple.html.twig` and `paragraph--w3css-image.html.twig`.
- In the sub-modules: the `paragraph--w3css-*.html.twig` template of each of these: 3D Carousel, 3D Flip Box, Accordion, Block, Card, Custom Block, Hero, Hero Full Width, Image Overlay, Modal, One Column, Parallax, Responsive Image (narrow and wide), Slideshow, Tabs, Three Columns and Two Columns.
- In the Content sub-module: `node--w3css-paragraphs-content.html.twig`.

What to do: if your theme holds a copy of any of these, compare it with the 2.0 version and apply your changes to the new one. The CSS class names inside the templates are kept (for example `p-container-inner`, `w3css_margin_padding`, `w3-row` and `content-title`), so your own CSS for these classes keeps working.

Changes inside the Content sub-module's node template, if you copied it:

- The background color wrapper no longer carries an inline `style` attribute. The wrapper now takes its id from the variable `w3css_element_id`, and the generated CSS file sets the color.
- The maximum width is no longer written as an inline `style` on the article. When a maximum width is set, the article gets the id `w3css_element_id` followed by `--article`.
- The author line class `node__author-info` is now `w3css-node__author-info`.

<!-- Sources: git diff --name-status ee54c92b19e2 HEAD -- '*.twig' (22 files); templates/paragraph--w3css-simple.html.twig:19; modules/w3css_paragraphs_content/templates/node--w3css-paragraphs-content.html.twig:82-89,107; 1.0.20 node template lines 13-31, 118 -->

## CSS classes

Most class names in the paragraph markup are unchanged. What changed:

**The page wrapper classes used by the Content sub-module's stylesheet.** If your own CSS targets `.w3css-content`, move it to `.w3css-page__content`. The Content sub-module's stylesheet in 1.0.20 targeted `#main-container-inner` and `.w3css-content`, which came from the W3CSS Theme 2.x page template. In 2.0 it targets `#w3css-main-region`, `.w3css-main-region__inner` and `.w3css-page__content`, which the W3CSS Theme 3.0 page template prints. The renames the W3CSS Theme 3.0 made are:

| W3CSS Theme 2.x | W3CSS Theme 3.0 |
|---|---|
| class `.w3css-content` | class `.w3css-page__content` |
| ID `#main-container` | ID `#w3css-main-region` |
| ID `#main-container-inner` | ID `#w3css-main-region-inner` |
| class `.main-container-inner` | class `.w3css-main-region__inner` |

The W3CSS Theme 3.0 ships a script that renames these in your own sub-theme and stored settings. See `docs/UPGRADING-TO-3.0.md` in the W3CSS Theme and its section on the class migration. If your site uses a theme other than the W3CSS Theme, the Content sub-module's selectors above are the ones to match against your own theme's wrapper classes.

**Admin form styling.** Fifteen selectors that styled the paragraph edit forms (the `.field--name-w3css-display-*` classes, `.form-radio`, `.layout-node-form`, `.element-container-wrapper` and `.field--widget-options-buttons`) are no longer styled by the module. Drupal still prints these classes; the module only stopped styling them. Your front end is not affected. Custom admin CSS that relied on the module's rules for them must supply its own.

**CSS variable.** The variable `--radio` is no longer declared. Custom CSS that reads it must define its own.

**Stylesheets.** The Claro and Seven admin stylesheets of the module were removed. The libraries that loaded them remain as deprecated aliases (see the next section). Custom code that loads these files by path must stop doing so.

<!-- Sources: modules/w3css_paragraphs_content/css/w3css-paragraphs-content-base.css lines 9-31 (2.0) vs git show ee54c92b19e2:same file lines 9-31 (1.0.20); d8w3css/src/Upgrade/ClassMap.php:114,131-132; d8w3css/templates/layout/page.html.twig:206-207,233; map section 1 "CSS classes" and --radio line 709 -->

## JavaScript and libraries

2.0 no longer loads jQuery for its own behaviors. The behaviors use `once()` and a new shared library, `w3css_paragraphs/shared` (`w3css_paragraphs.libraries.yml`, `shared`), which the sub-module libraries now depend on.

If you have custom code, check these:

- **Your own JavaScript relied on jQuery being loaded by W3CSS Paragraphs.** The `w3css-paragraphs` library and the carousel, accordion, modal, slideshow and tabs libraries no longer depend on `core/jquery`. Add `core/jquery` as a dependency of your own library.
- **Your theme uses `libraries-override` or `libraries-extend` on a W3CSS Paragraphs library.** The library ids `w3css-paragraphs`, `w3css-paragraphs-3d-carousel`, `w3css-paragraphs-accordion`, `w3css-paragraphs-modal`, `w3css-paragraphs-slideshow` and `w3css-paragraphs-tabs` changed their dependencies. Check that your override still does what you want.
- **Your own JavaScript extends or detaches the behavior `w3cssParagraphsAdmin`.** It no longer exists.
- **Your own JavaScript selects by the once ids `w3cssParagraphs3dCarousel` or `w3cssParagraphsSlideshow`.** These ids are no longer used.
- **Libraries `w3css-paragraphs-admin-claro` and `w3css-paragraphs-admin-seven`.** They are deprecated in 2.0.0 and removed in 3.0.0. They now only pull in `w3css-paragraphs-admin` and `w3css-paragraphs-swatches`. Use those two instead.
- **New libraries:** `shared`, `w3css-framework` (W3.CSS for themes other than the W3CSS Theme and its sub-themes), `w3css-paragraphs-add-dialog`, `w3css-paragraphs-admin`, `w3css-paragraphs-settings` and `w3css-paragraphs-swatches`.

Most sites have no custom code of this kind. If yours has none, nothing here needs action.

<!-- Sources: w3css_paragraphs.libraries.yml:1-30,31-40; map section 1 "Libraries" lines 240-253, 709, 814, 959, 2519 -->

## What else changed that needs no action

- The module's hook code moved from `.module` files into `src/Hook` classes in 2.0. Nothing is uninstalled by this and no stored data changes.
- The main module's Menu help service (`W3cssParagraphsMenuHooks`) was removed with the Menu module. Its only job was the help page.
- Some internal entries in the module's configuration files were written again in a new format. They mean the same as before. You do not need to do anything.


## Steps you must do by hand

1. Update Drupal core to 11.3 or later before you update W3CSS Paragraphs.
2. Update W3CSS Theme to 3.0 and W3CSS Paragraphs to 2.0 together, in one Composer command.
3. Keep Contact Formatter in your codebase until `drush updb` has finished, then uninstall and remove it.
4. Keep Menu Reference Render installed if you have Menu paragraphs.
5. If your theme copies any W3CSS Paragraphs template, compare each copy with the 2.0 version.
6. If your own CSS targets `.w3css-content`, change it to `.w3css-page__content`.
7. If you have custom JavaScript or library overrides for the module, check them against "JavaScript and libraries".

## Check your site after the update

1. Open the status report (Reports, Status report) and confirm there are no pending updates or errors.
2. Open a page with several paragraph types and compare it with the same page before the update.
3. Open the form of a paragraph (add or edit) and check the Display tab: its groups are closed and ordered.
4. If you have Menu paragraphs, open a page that shows one and check the menu is printed.
5. If you have a Contact Form paragraph, open its page and submit a test message.
6. Open the Recent log messages page (Reports) and look for entries from `w3css_paragraphs`. A customized form that the update left alone is logged there.

## Getting help

- Documentation: https://docs.flashwebcenter.com/w3css-paragraphs
- Issues: https://www.drupal.org/project/issues/w3css_paragraphs
- Full change list: `docs/UPGRADE-1.0.20-TO-2.0.0.md`
