# Sleeping Dwarf

`sleeping.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert - Coverted by: Arune

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tiny forest event: the player finds a sleeping dwarf and always walks away with gold scaled by level (between
level × `mingold` and level × `maxgold`). Two times in five the player steals a random amount in that range, two times
in five the dwarf wakes and drops the minimum, and one time in five he rolls over and the player gets the maximum.
The gain is written to the debug log. No choices, no risk.

## Installing on Resurrection
1. Unzip `sleeping.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `sleeping.php` in `modules/` and this README in `docs/sleeping/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `sleeping` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'sleeping'` to `resurrection_bundled_modules()` and
   `'sleeping' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 4–20, step 2 | Minimum gold to steal (times level) | 10 |
| maxgold | range 25–60, step 5 | Maximum gold to steal (times level) | 30 |

No player preferences.

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/sleeping/sleeping.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The `mingold` and `maxgold` settings are read as integers before they are multiplied (settings are strings, and a
  blank one would throw on PHP 8), and the random gold is cast to an integer (`e_rand()` can return a float).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/sleeping.php`](../../classic-lotgd/sleeping.php),
[`docs/modules/sleeping.md`](../../docs/modules/sleeping.md).
