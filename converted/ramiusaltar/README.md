# Altar of Ramius

`ramiusaltar.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** Enhas

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A simple graveyard event with no choices: the dead player relights a burned-out candle at an altar to Ramius and
gains `minfavor`-`maxfavor` favour (5-15 by default). If `favorda` is on, the Dark Arts specialty module is active and
the player's specialty is Dark Arts, the gain is doubled.

## Installing on Resurrection
1. Unzip `ramiusaltar.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `ramiusaltar.php` in `modules/` and this README in `docs/ramiusaltar/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `ramiusaltar` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'ramiusaltar'` to `resurrection_bundled_modules()` and
   `'ramiusaltar' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| minfavor | Minimum favour that can be gained | range 1-20 | 5 |
| maxfavor | Maximum favour that can be gained | range 1-20 | 15 |
| favorda | Ramius favours Dark Arts players more (double gain) | bool | Yes |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ramiusaltar/ramiusaltar.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast the favour settings to integers before `e_rand()` (an empty string there is a TypeError in PHP 8), and the
  roll to an integer (`e_rand()` returns a float when both ends are equal).

## Limits on Resurrection
- None known. The optional Dark Arts bonus uses `specialtydarkarts`, which Resurrection bundles.

## Original
The unconverted module and its documentation: [`classic-lotgd/ramiusaltar.php`](../../classic-lotgd/ramiusaltar.php),
[`docs/modules/ramiusaltar.md`](../../docs/modules/ramiusaltar.md).
