# Goose Walk

`goosewalk.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Harry Balzitch

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A one-screen forest event with no choices: wading through a flock of geese, the player finds a random amount of gold
between level × `mingold` and level × `maxgold`. The find is logged in the debug log.

## Installing on Resurrection
1. Copy `goosewalk.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'goosewalk'` to `resurrection_bundled_modules()` and
   `'goosewalk' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 10–100 | Minimum gold to find (multiplied by level) | 10 |
| maxgold | range 50–500 | Maximum gold to find (multiplied by level) | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`.
- The settings are read as integers and the gold found is cast to an integer (`get_module_setting()` returns a string;
  `e_rand()` can return a float).
- The ranges were 50–100 and 100–500, which the defaults (10 and 50) lie outside. Resurrection refuses a value outside
  its range, so the settings could not be saved as they stood. The lower bounds are lowered to the defaults (10 and
  50); the defaults and upper bounds are unchanged, so the gold found is as before.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/goosewalk.php`](../../modules/goosewalk.php),
[`docs/modules/goosewalk.md`](../../docs/modules/goosewalk.md).
