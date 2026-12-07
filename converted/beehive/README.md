# Bee Hive

`beehive.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A one-page forest event with no choices: the player breaks open an old bee hive. With the set chance (default 50%) it
holds honey and the player gains 2 forest fights; otherwise angry bees chase the player, who loses 2 forest fights if
they have at least 2 left.

## Installing on Resurrection
1. Copy `beehive.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'beehive'` to `resurrection_bundled_modules()` and
   `'beehive' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| percentage | Chance (0-100) the player gains rather than loses 2 turns | 50 |

No preferences.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The chance setting is cast to an integer before the comparison.

## Limits on Resurrection
None known. (The install and uninstall messages print on the Modules page, as in 1.1.2.)

## Original
The unconverted module and its documentation: [`modules/beehive.php`](../../modules/beehive.php),
[`docs/modules/beehive.md`](../../docs/modules/beehive.md).
