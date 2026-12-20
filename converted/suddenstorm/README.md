# Sudden Storm

`suddenstorm.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-page forest event with no choices: a sudden storm costs the player forest turns. Three times in five the storm
passes quickly and the player loses `minloss` turns; otherwise it is a long storm and they lose `maxloss` turns.
Turns never go below 0.

## Installing on Resurrection
1. Unzip `suddenstorm.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `suddenstorm.php` in `modules/` and this README in `docs/suddenstorm/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `suddenstorm` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'suddenstorm'` to `resurrection_bundled_modules()` and
   `'suddenstorm' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| minloss | range 1–10 | Turns lost in a short storm | 1 |
| maxloss | range 2–20 | Turns lost in a long storm | 3 |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/suddenstorm/suddenstorm.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The two settings are read as integers.

## Limits on Resurrection
None known. (As in the original, the loss is exactly `minloss` or `maxloss`, and "1 turns" is not pluralised.)

## Original
The unconverted module and its documentation: [`classic-lotgd/suddenstorm.php`](../../classic-lotgd/suddenstorm.php),
[`docs/modules/suddenstorm.md`](../../docs/modules/suddenstorm.md).
