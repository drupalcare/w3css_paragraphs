# Changelog

## 2.0.0 - 2026-12-10

Changes since 1.0.20.

### Breaking changes and update steps

- W3CSS Paragraphs 2.0 requires Drupal `^11.3 || ^12` and PHP 8.3 or later. It also requires Paragraphs 1.17 or later, Entity Reference Revisions 1.12 or later and Field Group 3.6 or later (4 is accepted); Composer installs them.
- It conflicts with `drupal/d8w3css` below 3.0, and W3CSS Theme 3.0 conflicts with W3CSS Paragraphs below 2.0. Update both in one command: `composer require "drupal/d8w3css:^3.0" "drupal/w3css_paragraphs:^2.0" -W`. If you use Amun, Amunet or Anhur, add its 3.0 release to the same command. A site that uses another theme only needs `composer require "drupal/w3css_paragraphs:^2.0" -W`.
- Then run `drush updb` and `drush cr`. The update functions add the site-wide setting for the heading level of paragraph titles (default `h3`, so pages print what they print today), correct a stored empty value in the 3D Carousel body field, and install core's Block Content module for the Custom Block sub-module. The post-update functions organize and close the Display tab groups, set the logo as the icon of paragraph types that have none, and generate the CSS files for existing paragraphs and content in batches. Each update checks what is in place first, so a second `drush updb` changes nothing.
- Menu paragraph type removed: W3CSS Paragraphs Menu is now an empty obsolete stub, and an update uninstalls it, so a site that had it enabled no longer stops `drush updb` with a missing-module error. Existing Menu paragraphs stay and keep working. Keep the Menu Reference Render module installed: 2.0 no longer requires it, and your Menu paragraphs show their menus through its formatter.
- Contact Form: the module no longer depends on Contact Formatter, which has no release for Drupal 11.3 or later. It provides its own formatter, `w3css_contact_form`, and an update switches your paragraph displays to it. Keep Contact Formatter in the codebase until `drush updb` has finished, then uninstall and remove it.
- Templates: most paragraph templates now extend a shared template, `templates/w3css-paragraph-base.html.twig`, and are much shorter. If your theme copies a W3CSS Paragraphs template, compare the copy with the 2.0 version. The background color and maximum width of the Content node template are no longer inline `style` attributes; the generated CSS file sets them.
- CSS: the module is built for W3CSS Theme 3.x class and id names (for example `.w3css-content` is now `.w3css-page__content`). The 2.x admin form styling for fifteen selectors and the `--radio` variable are removed. The libraries `w3css-paragraphs-admin-claro` and `w3css-paragraphs-admin-seven` are deprecated and are removed in 3.0.0; use `w3css-paragraphs-admin` and `w3css-paragraphs-swatches`.
- JavaScript: the module no longer loads jQuery for its own behaviors. If your own script relied on that, add `core/jquery` to your own library. The once ids `w3cssParagraphs3dCarousel` and `w3cssParagraphsSlideshow` are now `w3css-paragraphs-3d-carousel` and `w3css-paragraphs-slideshow`, and the behavior `w3cssParagraphsAdmin` no longer exists. Check any `libraries-override` or `libraries-extend` of the module's libraries, whose dependencies changed.
- The full step list is in `docs/UPGRADING-TO-2.0.md`.

### Bug fixes

- The 3D Carousel body field no longer ships an empty value that fails strict configuration schema; `w3css_paragraphs_3d_carousel_update_9005` corrects sites that stored it.
- The Display tab field group updates add each child once, so running them again no longer adds duplicates.
- 3D Carousel: the arrows at the ends stay visible and disabled, and focus rings are back.
- Keyboard and structure: visible focus inside clipped paragraphs, reduced motion for parallax, and tab arrow keys that follow the layout on screen.
- Sub-modules: logical properties, a flex tab bar and a flex accordion header.

### Features

- Built for W3CSS Theme 3.x: one W3.CSS copy (the module's own loads only on other themes), unlayered CSS with most `!important` removed, and color classes that read the theme's tokens.
- Bundle CSS is built into generated files instead of inline styles in the templates, and the module has no jQuery.
- New site-wide setting for the heading level of paragraph titles, at Configuration, Content authoring, W3CSS Paragraphs.
- The Display tab of each paragraph form is organized into Background, Text, Border and Spacing groups, closed by default, with color swatches.
- The W3CSS logo is the type icon of each bundle and appears on the settings page; `logo.png` is added for the drupal.org project page and Project Browser.
- Help pages of the module and its 22 sub-modules follow the drupal.org help text standard, and module and theme descriptions are short statements that begin with a verb.
- Documentation: `README.md` follows the drupal.org README template and links to https://docs.flashwebcenter.com/w3css-paragraphs, and `composer.json` `support.docs` points there (it pointed to the drupal.org documentation page). New guides `docs/UPGRADING-TO-2.0.md` and `docs/UPGRADE-1.0.20-TO-2.0.0.md` (a generated list of every changed file).
- The `composer.json` of 22 sub-modules had homepage, issues and source links to drupal.org projects that do not exist; they now point to the `w3css_paragraphs` project.
- Hooks moved from procedural `.module` code into `src/Hook` classes with injected services, and the Kernel tests cover the install, update and uninstall paths.

### Compatibility

- Drupal `^11.3 || ^12` (1.x allowed Drupal 10), PHP 8.3 or later.
- Requires Paragraphs 1.17, Entity Reference Revisions 1.12 and Field Group 3.6 or 4.
- Conflicts with W3CSS Theme (`drupal/d8w3css`) below 3.0; W3CSS Theme 3.0 is suggested.
