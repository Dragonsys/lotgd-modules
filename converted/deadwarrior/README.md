# Dead Warrior

`deadwarrior.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Harry Balzitch

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A one-screen forest event with no choices: the player trips over the body of a slain warrior and finds a pouch of
gold, a random amount between `level × mingold` and `level × maxgold` (10–100 per level by default). The find is
written to the debug log.

## Installing on Resurrection
1. Copy `deadwarrior.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'deadwarrior'` to `resurrection_bundled_modules()` and
   `'deadwarrior' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| mingold | Minimum gold to find (per level) | range 10-50, step 5 | 10 |
| maxgold | Maximum gold to find (per level) | range 100-1000, step 10 | 100 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast both settings to integers before multiplying (settings are strings; `''` in arithmetic is a TypeError in PHP 8).

## Limits on Resurrection
- None known. As in the original there is no daily limit.

## Original
The unconverted module and its documentation: [`modules/deadwarrior.php`](../../modules/deadwarrior.php),
[`docs/modules/deadwarrior.md`](../../docs/modules/deadwarrior.md).
