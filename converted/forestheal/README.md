# Random Forest Healer

`forestheal.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Joshua Ecklund

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event: the player meets a healer. With the `percenthurt` chance (and more than 1 hitpoint) she is an evil
healer who takes a random number of hitpoints, never killing. Otherwise she heals a random amount up to the player's
maximum; a player already at full health loses a forest fight instead.

## Installing on Resurrection
1. Copy `forestheal.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'forestheal'` to `resurrection_bundled_modules()` and
   `'forestheal' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| percenthurt | Chance to get hurt (0–100) | 10 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The `percenthurt` setting is read as an integer before it is compared.
- The forest fight lost at full health is taken only if the player has one. Turns are an unsigned column: 1.1.2 on a
  non-strict MySQL stored the original's -1 as 0, but Resurrection's strict MariaDB refuses a negative value and the
  page dies. A player with no turns still sees the message and keeps 0, as in 1.1.2.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/forestheal.php`](../../modules/forestheal.php),
[`docs/modules/forestheal.md`](../../docs/modules/forestheal.md).
