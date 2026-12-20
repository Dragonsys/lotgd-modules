# Gopher Hole

`gopherhole.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Harry Balzitch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-screen forest event with no choices: the player steps into a gopher hole and traps a sleeping leprechaun, who
pays a random amount of gold between level × `mingold` and level × `maxgold` for his freedom. The find is logged in
the debug log.

## Installing on Resurrection
1. Unzip `gopherhole.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gopherhole.php` in `modules/` and this README in `docs/gopherhole/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gopherhole` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gopherhole'` to `resurrection_bundled_modules()` and
   `'gopherhole' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 100–300 | Minimum gold to find (multiplied by level) | 100 |
| maxgold | range 100–1000 | Maximum gold to find (multiplied by level) | 100 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gopherhole/gopherhole.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The settings are read as integers and the gold found is cast to an integer (`get_module_setting()` returns a string;
  `e_rand()` can return a float).
- `maxgold`'s range was 500–1000, which its default (100) lies outside. Resurrection refuses a value outside its range,
  so the settings could not be saved as they stood. Its lower bound is lowered to the default (100); the default and
  upper bound are unchanged, so the gold found is as before (exactly level × 100 until an admin raises `maxgold`).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/gopherhole.php`](../../classic-lotgd/gopherhole.php),
[`docs/modules/gopherhole.md`](../../docs/modules/gopherhole.md).
