# Getting Lost

`gotlost.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Kevin Hatfield - Arune

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-line forest event with no choices: the player gets lost and loses one forest turn. The loss is logged in the
debug log.

## Installing on Resurrection
1. Unzip `gotlost.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `gotlost.php`
   in `modules/` and this README in `docs/gotlost/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gotlost` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gotlost'` to `resurrection_bundled_modules()` and
   `'gotlost' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gotlost/gotlost.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The turn loss never takes turns below 0 (`turns` is unsigned, and strict MariaDB refuses -1, which killed the page).
  A player with no turns left loses nothing, which is what 1.1.2 on non-strict MySQL stored anyway.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/gotlost.php`](../../classic-lotgd/gotlost.php),
[`docs/modules/gotlost.md`](../../docs/modules/gotlost.md).
