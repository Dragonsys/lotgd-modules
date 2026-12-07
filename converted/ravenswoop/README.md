# Raven Swoop

`ravenswoop.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A short forest event with no choices that is always a small setback: a raven swoops at the player, who loses one
charm point, 5% or 25% of their current hitpoints, or one forest turn (each with equal chance).

## Installing on Resurrection
1. Copy `ravenswoop.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'ravenswoop'` to `resurrection_bundled_modules()` and
   `'ravenswoop' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The charm point and the forest turn are taken only if the player has one. Both are unsigned columns: strict
  MariaDB refuses a negative value and the page dies (1.1.2 on non-strict MySQL stored 0).
- The reduced hitpoints are rounded to an integer (they were a float, which 1.1.2's MySQL rounded when saving).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/ravenswoop.php`](../../modules/ravenswoop.php),
[`docs/modules/ravenswoop.md`](../../docs/modules/ravenswoop.md).
