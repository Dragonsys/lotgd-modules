# Fallen Samurai

`fallensam.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Harry B and Kenny Chu

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tiny forest special with no choices: the player stumbles over a dead samurai and takes the gold in his pouch,
between level × `mingold` and level × `maxgold` gold (10 to 100 per level with the defaults).

## Installing on Resurrection
1. Unzip `fallensam.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `fallensam.php` in `modules/` and this README in `docs/fallensam/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `fallensam` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'fallensam'` to `resurrection_bundled_modules()` and
   `'fallensam' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 10–200 | Minimum gold to find (multiplied by level) | 10 |
| maxgold | range 100–1000 | Maximum gold to find (multiplied by level) | 100 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/fallensam/fallensam.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; line endings normalised to LF.
- The settings are read as integers, and the gold found is cast to an integer (`e_rand()` can return a float).
- The slider ranges were 100–200 and 500–1000, which the defaults (10 and 100) lie outside. Resurrection refuses a
  value outside its range, so the settings could not be saved as they stood. The lower bounds are lowered to the
  defaults (10 and 100); the defaults and upper bounds are unchanged, so the gold found is as before.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/fallensam.php`](../../classic-lotgd/fallensam.php),
[`docs/modules/fallensam.md`](../../docs/modules/fallensam.md).
