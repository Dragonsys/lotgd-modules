# Old Bridge

`oldbridge.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event: the player reaches a rickety old bridge over a ravine. Going another way costs a forest turn.
Crossing at level 6 or higher can kill the player (losing 5% experience), leave them at 1 hitpoint with 3% less
experience (and 1 attack point lost if attack is 32 or more), or give 5% more experience. Below level 6 the player is
always saved but loses 2 forest turns.

## Installing on Resurrection
1. Copy `oldbridge.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'oldbridge'` to `resurrection_bundled_modules()` and
   `'oldbridge' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The experience changes are cast to integers (`round()` returns a float).
- "Go another way" takes its forest turn only if the player has one. Turns are an unsigned column: strict MariaDB
  refuses a negative value and the page dies (1.1.2 on non-strict MySQL stored 0).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/oldbridge.php`](../../modules/oldbridge.php),
[`docs/modules/oldbridge.md`](../../docs/modules/oldbridge.md).
