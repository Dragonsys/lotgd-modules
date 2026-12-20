# Goose Walk

`goosewalk.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Harry Balzitch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-screen forest event with no choices: wading through a flock of geese, the player finds a random amount of gold
between level × `mingold` and level × `maxgold`. The find is logged in the debug log.

## Installing on Resurrection
1. Copy `goosewalk.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `goosewalk` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'goosewalk'` to `resurrection_bundled_modules()` and
   `'goosewalk' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 10–100 | Minimum gold to find (multiplied by level) | 10 |
| maxgold | range 50–500 | Maximum gold to find (multiplied by level) | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/goosewalk/goosewalk.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The settings are read as integers and the gold found is cast to an integer (`get_module_setting()` returns a string;
  `e_rand()` can return a float).
- The ranges were 50–100 and 100–500, which the defaults (10 and 50) lie outside. Resurrection refuses a value outside
  its range, so the settings could not be saved as they stood. The lower bounds are lowered to the defaults (10 and
  50); the defaults and upper bounds are unchanged, so the gold found is as before.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/goosewalk.php`](../../classic-lotgd/goosewalk.php),
[`docs/modules/goosewalk.md`](../../docs/modules/goosewalk.md).
