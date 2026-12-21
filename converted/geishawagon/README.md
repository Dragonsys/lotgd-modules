# Geisha Wagon

`geishawagon.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Harry B and Kenny Chu

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: a travelling wagon of Geisha offers its service for a gem. Paying gives one of four rewards (10 forest
fights and 10 hitpoints, 5 gems, +5 maximum hitpoints, or three specialty increments); a player with no gems is given
2 gems instead. Declining gives +5 charm.

## Installing on Resurrection
1. Unzip `geishawagon.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `geishawagon.php` in `modules/` and this README in `docs/geishawagon/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `geishawagon` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'geishawagon'` to `resurrection_bundled_modules()` and
   `'geishawagon' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/geishawagon/geishawagon.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Nothing else needed changing: the gem is taken only when the player has one, and every other change adds.

## Limits on Resurrection
- The text is suggestive; consider whether it suits your server (as the original's documentation notes).

## Original
The unconverted module and its documentation: [`classic-lotgd/geishawagon.php`](../../classic-lotgd/geishawagon.php),
[`docs/modules/geishawagon.md`](../../docs/modules/geishawagon.md).
