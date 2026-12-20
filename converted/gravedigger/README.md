# Grave Digger

`gravedigger.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A short forest event: the player meets the grave digger's corpse cart. With `chance`% probability the player catches
"the English Sweats", "a cold" or "a virus" (flavour only) and gets the buff "Corpse Sickness" (20 rounds, attack and
defense × 0.9). Otherwise the player steps out of the way and nothing happens.

## Installing on Resurrection
1. Unzip `gravedigger.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gravedigger.php` in `modules/` and this README in `docs/gravedigger/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gravedigger` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gravedigger'` to `resurrection_bundled_modules()` and
   `'gravedigger' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| chance | range 30–90, step 5 | Chance (%) the player gets sick | 60 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gravedigger/gravedigger.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The `chance` setting is read as an integer.
- `if ($randx==1 or 4)` is left as it was: it is always true, but the later checks for 2 and 3 override it, so the
  illness names come out as the author meant and nothing throws.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/gravedigger.php`](../../classic-lotgd/gravedigger.php),
[`docs/modules/gravedigger.md`](../../docs/modules/gravedigger.md).
