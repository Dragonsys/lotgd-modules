# Forest Fire

`forestfire.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A short forest event: the forest is on fire and the player runs for their life, losing one forest fight if they have
one left. There are no choices.

## Installing on Resurrection
1. Unzip `forestfire.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `forestfire.php` in `modules/` and this README in `docs/forestfire/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `forestfire` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'forestfire'` to `resurrection_bundled_modules()` and
   `'forestfire' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestfire/forestfire.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The large "F I R E !" heading was wrapped in `<font size='+3'>`, which the Content Security Policy rules out. It now
  uses `resurrection_presentation('larger')` / `resurrection_presentation('larger-end')` (the `.rz-larger` class).

## Limits on Resurrection
- The file keeps the original's commented-out line for an optional forest-fire picture. If you turn it on, remove its
  `width`, `height` and `align` attributes and keep the image on your own server (the policy allows only the game's
  own images).

## Original
The unconverted module and its documentation: [`classic-lotgd/forestfire.php`](../../classic-lotgd/forestfire.php),
[`docs/modules/forestfire.md`](../../docs/modules/forestfire.md).
