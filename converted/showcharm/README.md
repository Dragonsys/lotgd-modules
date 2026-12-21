# Charm Display

`showcharm.php` · **Category:** Stat Display · **Version:** 2.0.1 · **Author:** Joshua Ecklund

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Charm" line (in yellow) under "Vital Info" in the character stats, showing the player's exact charm value.
Nothing else.

## Installing on Resurrection
1. Unzip `showcharm.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `showcharm.php` in `modules/` and this README in `docs/showcharm/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `showcharm` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'showcharm'` to `resurrection_bundled_modules()` and
   `'showcharm' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.11 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/showcharm/showcharm.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.

## Limits on Resurrection
- None known. It shows the exact charm number, which the game normally keeps hidden.

## Original
The unconverted module and its documentation: [`classic-lotgd/showcharm.php`](../../classic-lotgd/showcharm.php),
[`docs/modules/showcharm.md`](../../docs/modules/showcharm.md).
