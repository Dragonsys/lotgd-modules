# Save Fairy

`savefairy.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert, converted by Arune

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tiny forest event: the player hears a squeal, finds a fairy caught in a spider's web and frees her. She sprinkles
the player with pixie dust, giving 1 charm. Text only, no choices.

## Installing on Resurrection
1. Unzip `savefairy.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `savefairy.php` in `modules/` and this README in `docs/savefairy/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `savefairy` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'savefairy'` to `resurrection_bundled_modules()` and
   `'savefairy' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/savefairy/savefairy.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Robert, converted by Arune".

## Limits on Resurrection
None known. (Weight 100 with a sure charm point makes charm easy to farm; consider a lower event weight.)

## Original
The unconverted module and its documentation: [`classic-lotgd/savefairy.php`](../../classic-lotgd/savefairy.php),
[`docs/modules/savefairy.md`](../../docs/modules/savefairy.md).
