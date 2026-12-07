# Geisha Wagon

`geishawagon.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Harry B and Kenny Chu

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event: a travelling wagon of Geisha offers its service for a gem. Paying gives one of four rewards (10 forest
fights and 10 hitpoints, 5 gems, +5 maximum hitpoints, or three specialty increments); a player with no gems is given
2 gems instead. Declining gives +5 charm.

## Installing on Resurrection
1. Copy `geishawagon.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'geishawagon'` to `resurrection_bundled_modules()` and
   `'geishawagon' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Added the entry guard; dropped the closing `?>`.
- Nothing else needed changing: the gem is taken only when the player has one, and every other change adds.

## Limits on Resurrection
- The text is suggestive; consider whether it suits your server (as the original's documentation notes).

## Original
The unconverted module and its documentation: [`modules/geishawagon.php`](../../modules/geishawagon.php),
[`docs/modules/geishawagon.md`](../../docs/modules/geishawagon.md).
