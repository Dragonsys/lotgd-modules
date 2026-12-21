# Bee Hive

`beehive.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-page forest event with no choices: the player breaks open an old bee hive. With the set chance (default 50%) it
holds honey and the player gains 2 forest fights; otherwise angry bees chase the player, who loses 2 forest fights if
they have at least 2 left.

## Installing on Resurrection
1. Unzip `beehive.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `beehive.php`
   in `modules/` and this README in `docs/beehive/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `beehive` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'beehive'` to `resurrection_bundled_modules()` and
   `'beehive' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| percentage | Chance (0-100) the player gains rather than loses 2 turns | 50 |

No preferences.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/beehive/beehive.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The chance setting is cast to an integer before the comparison.

## Limits on Resurrection
None known. (The install and uninstall messages print on the Modules page, as in 1.1.2.)

## Original
The unconverted module and its documentation: [`classic-lotgd/beehive.php`](../../classic-lotgd/beehive.php),
[`docs/modules/beehive.md`](../../docs/modules/beehive.md).
