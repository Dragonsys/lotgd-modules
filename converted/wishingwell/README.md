# Wishingwell

`wishingwell.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** DaFish, updated by Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player finds a wishing well with a slide down into it and may ride it wishing for power, speed,
experience or wealth, or leave. Power gives a "Well Power" attack buff or burns away 70% of hitpoints; speed gives or
costs a turn or two; experience gives 2% or 5% more experience but may cost 70% of hitpoints; wealth gives level x 50
gold and 1–3 gems half the time. Each wish has some "nothing happens" results.

## Installing on Resurrection
1. Unzip `wishingwell.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `wishingwell.php` in `modules/` and this README in `docs/wishingwell/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `wishingwell` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'wishingwell'` to `resurrection_bundled_modules()` and
   `'wishingwell' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/wishingwell/wishingwell.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- Removed the HTML `<br>` from the author text (shown escaped on Resurrection); it now reads "DaFish, updated by
  Robert" with the original colour codes.
- The hitpoint losses and experience gains are rounded to integers (`(int)round(...)`), so no float is written to an
  integer field (PHP 8 deprecation). The amounts are the same as before.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/wishingwell.php`](../../classic-lotgd/wishingwell.php),
[`docs/modules/wishingwell.md`](../../docs/modules/wishingwell.md).
