# Pool of Water

`pool.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A small forest event: the player finds a clear pool of water. Drinking from it gives one of five small bonuses with
equal odds: one extra forest turn, one gold coin, or 1, 2 or 3 hitpoints (which can go above the maximum). Not
drinking does nothing.

## Installing on Resurrection
1. Copy `pool.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'pool'` to `resurrection_bundled_modules()` and
   `'pool' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- Nothing else needed changing.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/pool.php`](../../modules/pool.php),
[`docs/modules/pool.md`](../../docs/modules/pool.md).
