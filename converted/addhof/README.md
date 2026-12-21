# Add HOF

`addhof.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Hall of Fame" link to the village, the Shades and the graveyard, so players can reach the Hall of Fame from
more places, including while dead.

## Installing on Resurrection
1. Unzip `addhof.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `addhof.php` in
   `modules/` and this README in `docs/addhof/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `addhof` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'addhof'` to `resurrection_bundled_modules()` and
   `'addhof' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/addhof/addhof.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
- The link goes under whatever nav heading is current when the hook runs, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/addhof.php`](../../classic-lotgd/addhof.php),
[`docs/modules/addhof.md`](../../docs/modules/addhof.md).
