# FAQ - Add Your Own

`faq_addown.php` · **Category:** FAQ · **Version:** 1.0.1 · **Author:** MarcTheSlayer, written for Sara

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets the admin add a custom FAQ section and a "Site Rules" page by typing text into the module settings, without
editing any files. The FAQ section is a link in the FAQ contents that opens a page showing the `qanda` text; if `index`
is on, a "Site Rules" link on the login page shows the `randg` text. Line breaks become new lines and colour codes work.
Both pages can be viewed without logging in.

## Installing on Resurrection
1. Unzip `faq_addown.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `faq_addown.php` in `modules/` and this README in `docs/faq_addown/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `faq_addown` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'faq_addown'` to `resurrection_bundled_modules()` and
   `'faq_addown' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| title | Link text to this FAQ | string (255) | Frequently Asked Questions that Sara knows the Answers to |
| qanda | Your questions and answers | textarea (4096) | three example Q&As |
| index | Link to rules on homepage? | bool | 1 |
| title2 | Link text for the homepage link | string (255) | Site Rules |
| randg | Your rules and guidelines | textarea (4096) | three example rules |

No player preferences.

## Changes from the original
- Version raised from 0.0.2 to 1.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/faq_addown/faq_addown.zip>). Nothing else changed from the tested 1.0.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- `qanda` and `randg` were type `textarearesizeable,35`, which Resurrection refuses (the module could not be
  configured); they are now `textarea`. Their text is limited to 4096 characters.
- The FAQ contents link now passes the `title` setting as a `%s` argument and escapes it with `htmlspecialchars()`:
  before, it was pasted into the format string as raw HTML, so a `%` in it would break the format and HTML in it
  would be printed as markup. Colour codes still work.
- Escaped the translated "Return to Contents" text put into the popup's markup.
- Cast settings to strings before `full_sanitize()` and `str_replace()` (no `null` to string functions).
- Author colour codes kept (as the bundled `game_fivesix` does); there was no HTML in the author text.

## Limits on Resurrection
- The FAQ page is a popup page (as in 1.1.2); the "Return to Contents" links go to `petition.php?op=faq`, which
  Resurrection still has.
- The page is an `allowanonymous` module page with `override_forced_nav`, as in the original; it only shows text.

## Original
The unconverted module and its documentation: [`classic-lotgd/faq_addown.php`](../../classic-lotgd/faq_addown.php),
[`docs/modules/faq_addown.md`](../../docs/modules/faq_addown.md).
