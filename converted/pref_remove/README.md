# Useless Pref Removal

`pref_remove.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives megausers a Grotto page that finds module preferences stored under a module name made only of digits (junk left by a
badly written module) and deletes them. The page shows how many rows were found and which names they belong to, and asks
before anything is deleted.

## Installing on Resurrection
1. Copy `pref_remove.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pref_remove` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pref_remove'` to `resurrection_bundled_modules()` and
   `'pref_remove' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pref_remove/pref_remove.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The original removed every preference row whose module name was a number (PHP's `is_numeric`, which also counts `1e5`
  and the like), and did it from a link. The module now removes only rows whose module name is made of the digits 0 to 9
  and nothing else, and only when no installed module has that name. The count shown and the delete use the same rule
  (one bound query).
- The page is staff-only (megausers, checked on the page itself). It shows the count and the first 15 names with their row
  counts, then a button (POST with the game's one-use action token), then the game's own question with the numbers, and
  only then deletes. The answer is tied to the count shown, so if the list changed in between nothing is deleted; a
  repeated or forged post deletes nothing.
- A line in the game log (category "prefs removal") records who deleted how many rows of how many names.
- The nav link is shown only to megausers.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/pref_remove.php`](../../classic-lotgd/pref_remove.php),
[`docs/modules/pref_remove.md`](../../docs/modules/pref_remove.md).
