# Commands for upgrading W3CSS Paragraphs from 1.0 to 2.0

Every command used during the upgrade, in the order you run them. Run them from your project folder, the one with `composer.json`.

The full guide, with the reason for each step, is `docs/UPGRADING-TO-2.0.md`.

The module ships no Drush commands of its own. The upgrade uses Composer and Drupal core's Drush commands.

## 1. Update the code

| Your site uses | Command |
|---|---|
| W3CSS Paragraphs with the W3CSS Theme | `composer require "drupal/d8w3css:^3.0" "drupal/w3css_paragraphs:^2.0" -W` |
| W3CSS Paragraphs with a W3CSS sub-theme (Amun shown) | `composer require "drupal/d8w3css:^3.0" "drupal/amun-amun:^3.0" "drupal/w3css_paragraphs:^2.0" -W` |
| W3CSS Paragraphs with any other theme | `composer require "drupal/w3css_paragraphs:^2.0" -W` |

W3CSS Paragraphs 2.0 and the W3CSS Theme 3.0 each conflict with the older major version of the other, so update them in one command. The sub-theme packages are `drupal/amun-amun`, `drupal/amunet-amunet` and `drupal/anhur-anhur`.

Keep the Contact Formatter module in your codebase for now. The update reads your old contact form displays from it.

## 2. Run the database updates

| Command | What it does |
|---|---|
| `drush updatedb:status` | Optional. Lists the updates that are waiting, without running them. |
| `drush updb` | Runs 3 update functions and 8 post-update functions. They add the heading level setting for paragraph titles (default `h3`), correct a stored 3D Carousel value, install core's Block Content module for the Custom Block sub-module, switch contact form displays to the module's own formatter, restore the custom block field, set paragraph type icons, organize and close the Display tab groups, generate the CSS files for existing paragraphs in batches, and uninstall W3CSS Paragraphs Menu. Read the messages it prints. |
| `drush cr` | Rebuilds the caches. |
| `drush cex` | Exports the configuration, so other environments get the changes. Commit the export. |

The CSS generation runs in batches of 50 items and takes the longest on a large site. If an item fails, the run continues and the message says how many failed; those items keep their look through a style element in the page head.

If you cannot use Drush, open `/update.php` in the browser instead of `drush updb`, then clear the caches at Configuration, Development, Performance.

## 3. Remove Contact Formatter

Only after `drush updb` has finished:

| Command | What it does |
|---|---|
| `drush pm:uninstall contact_formatter` | Uninstalls the module. |
| `composer remove drupal/contact_formatter` | Removes its code. |

## 4. Check the result

| Command | What you should see |
|---|---|
| `drush updb` | "No pending updates." Every update checks what is already in place, so a second run changes nothing. |
| `drush cr` | Finishes without errors. |

If your site also runs Solo, the same `drush updb` runs Solo's updates too. Read the Solo upgrade guide as well.

When you report a problem, say which version you updated from and to, and quote the message `drush updb` printed.
