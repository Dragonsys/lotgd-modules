# Travelers

`travelers.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert - Converted by: Arune

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A short forest event with no choices: the player kneels to drink at a sparkling stream, shares the water and some
tales of the thieves of Dwarf Village with another traveler, and walks away with 1 more charm point.

## Installing on Resurrection
1. Unzip `travelers.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `travelers.php` in `modules/` and this README in `docs/travelers/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `travelers` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'travelers'` to `resurrection_bundled_modules()` and
   `'travelers' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/travelers/travelers.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.

## Limits on Resurrection
None known. (As in the original, the charm point is free and unlimited at event chance 100.)

## Original
The unconverted module and its documentation: [`classic-lotgd/travelers.php`](../../classic-lotgd/travelers.php),
[`docs/modules/travelers.md`](../../docs/modules/travelers.md).
