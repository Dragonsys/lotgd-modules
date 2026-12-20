# Hit Counter

`hitcount.php` · **Category:** General · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows a simple hit counter, "Current Hit Count: N", on the game's front (login) page, and adds 1 to the stored count on
every view. It can show above the login form or at the foot of the page.

## Installing on Resurrection
1. Unzip `hitcount.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `hitcount.php` in `modules/` and this README in `docs/hitcount/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `hitcount` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'hitcount'` to `resurrection_bundled_modules()` and
   `'hitcount' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| count | Current hit count | 100 |
| hook | Where to show it: 1 Above Login (near statue), 2 Below Display Selector (page foot) | 2 |

## Changes from the original
- Version raised from 0.4 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/hitcount/hitcount.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard; dropped the closing `?>`.
- The count is read as an integer before `number_format()` (a `''` or `null` value is a TypeError on PHP 8).

## Limits on Resurrection
- Every view of the front page writes the setting (extra database load on a busy site), and reloads count as hits,
  as in the original.
- Resurrection's front page has no display selector; with `hook` = 2 the count shows at the foot of the page's content.

## Original
The unconverted module and its documentation: [`classic-lotgd/hitcount.php`](../../classic-lotgd/hitcount.php),
[`docs/modules/hitcount.md`](../../docs/modules/hitcount.md).
