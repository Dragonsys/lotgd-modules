# Butter Cup

`buttercup.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A tiny forest event with no choices: the player dozes off among honeysuckle and buttercups. A player below maximum
hitpoints wakes refreshed with 5 more hitpoints; a player at full health loses one forest fight to the nap.

## Installing on Resurrection
1. Copy `buttercup.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'buttercup'` to `resurrection_bundled_modules()` and
   `'buttercup' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The forest fight is taken only if the player has one left. Turns are an unsigned column: 1.1.2 on a non-strict MySQL
  stored the original's -1 as 0, but Resurrection's strict MariaDB refuses a negative value and the page dies. A player
  with no turns left still sees the message and keeps 0, as in 1.1.2.

## Limits on Resurrection
- The +5 heal is still not capped, so a player 1-4 HP below maximum ends slightly above it (as in the original).
- The install and uninstall messages print on the Modules page, as in 1.1.2.

## Original
The unconverted module and its documentation: [`modules/buttercup.php`](../../modules/buttercup.php),
[`docs/modules/buttercup.md`](../../docs/modules/buttercup.md).
