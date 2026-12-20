# Confront

`confront.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A short joke forest event: the player meets MightyE, the author of LoGD. If the player has more than one forest fight
left, half the time he ties them to a tree and they lose two forest fights. Otherwise he says hello and wanders off,
and one time in four hands over an extra forest fight. There are no choices.

## Installing on Resurrection
1. Copy `confront.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `confront` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'confront'` to `resurrection_bundled_modules()` and
   `'confront' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/confront/confront.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.

## Limits on Resurrection
- The `travel` event (chance 100) never fires: it belongs to the Cities module, which Resurrection does not have. The
  registration is kept because it is harmless; only the forest event runs.

## Original
The unconverted module and its documentation: [`classic-lotgd/confront.php`](../../classic-lotgd/confront.php),
[`docs/modules/confront.md`](../../docs/modules/confront.md).
