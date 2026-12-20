# Lose Gold

`losegold.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Kevin Hatfield - Arune

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with no choices or settings: the player somehow drops all the gold they are carrying. Gold on hand is
set to 0 and the loss is written to the debug log; bank gold is not touched.

## Installing on Resurrection
1. Unzip `losegold.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `losegold.php` in `modules/` and this README in `docs/losegold/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `losegold` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'losegold'` to `resurrection_bundled_modules()` and
   `'losegold' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None. No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/losegold/losegold.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`. Nothing else needed changing.

## Limits on Resurrection
- None known. It always takes all carried gold at chance 100; lower its chance in the module's event settings if that
  is too harsh.

## Original
The unconverted module and its documentation: [`classic-lotgd/losegold.php`](../../classic-lotgd/losegold.php),
[`docs/modules/losegold.md`](../../docs/modules/losegold.md).
