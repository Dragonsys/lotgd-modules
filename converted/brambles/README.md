# Brambles

`brambles.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** LoneStrider of Legendgard

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A short, purely negative forest event with no choices: the player stumbles into a patch of brambles and thorns and
loses half their current hitpoints (rounded) and a tenth of their remaining forest fights (rounded). It cannot kill.

## Installing on Resurrection
1. Unzip `brambles.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `brambles.php` in `modules/` and this README in `docs/brambles/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `brambles` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'brambles'` to `resurrection_bundled_modules()` and
   `'brambles' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.5 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/brambles/brambles.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard; dropped the closing `?>`.
- The hitpoint and turn losses are whole numbers (`(int)round(...)`, PHP 8 float-to-int deprecation); the amounts are
  unchanged.

## Limits on Resurrection
None known. (The event sets `specialinc` but adds no links; the game's event handler clears it and shows the forest,
as in 1.1.2.)

## Original
The unconverted module and its documentation: [`classic-lotgd/brambles.php`](../../classic-lotgd/brambles.php),
[`docs/modules/brambles.md`](../../docs/modules/brambles.md).
