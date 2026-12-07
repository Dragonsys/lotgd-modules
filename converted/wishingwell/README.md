# Wishingwell

`wishingwell.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** DaFish, updated by Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event: the player finds a wishing well with a slide down into it and may ride it wishing for power, speed,
experience or wealth, or leave. Power gives a "Well Power" attack buff or burns away 70% of hitpoints; speed gives or
costs a turn or two; experience gives 2% or 5% more experience but may cost 70% of hitpoints; wealth gives level x 50
gold and 1–3 gems half the time. Each wish has some "nothing happens" results.

## Installing on Resurrection
1. Copy `wishingwell.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'wishingwell'` to `resurrection_bundled_modules()` and
   `'wishingwell' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- Removed the HTML `<br>` from the author text (shown escaped on Resurrection); it now reads "DaFish, updated by
  Robert" with the original colour codes.
- The hitpoint losses and experience gains are rounded to integers (`(int)round(...)`), so no float is written to an
  integer field (PHP 8 deprecation). The amounts are the same as before.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/wishingwell.php`](../../modules/wishingwell.php),
[`docs/modules/wishingwell.md`](../../docs/modules/wishingwell.md).
