# Useless Pref Removal

`pref_remove.php` · **Category:** Administrative · **Version:** 2.0 · **Author:** Chris Vorndran

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Gives megausers a Grotto page that finds module preferences stored under a module name made only of digits (junk left by a
badly written module) and deletes them. The page shows how many rows were found and which names they belong to, and asks
before anything is deleted.

## Installing on Resurrection
1. Copy `pref_remove.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'pref_remove'` to `resurrection_bundled_modules()` and
   `'pref_remove' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/pref_remove.php`](../../modules/pref_remove.php),
[`docs/modules/pref_remove.md`](../../docs/modules/pref_remove.md).
