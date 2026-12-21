# Random Forest Healer

`forestheal.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Joshua Ecklund

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player meets a healer. With the `percenthurt` chance (and more than 1 hitpoint) she is an evil
healer who takes a random number of hitpoints, never killing. Otherwise she heals a random amount up to the player's
maximum; a player already at full health loses a forest fight instead.

## Installing on Resurrection
1. Unzip `forestheal.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `forestheal.php` in `modules/` and this README in `docs/forestheal/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `forestheal` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'forestheal'` to `resurrection_bundled_modules()` and
   `'forestheal' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| percenthurt | Chance to get hurt (0–100) | 10 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestheal/forestheal.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The `percenthurt` setting is read as an integer before it is compared.
- The forest fight lost at full health is taken only if the player has one. Turns are an unsigned column: 1.1.2 on a
  non-strict MySQL stored the original's -1 as 0, but Resurrection's strict MariaDB refuses a negative value and the
  page dies. A player with no turns still sees the message and keeps 0, as in 1.1.2.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/forestheal.php`](../../classic-lotgd/forestheal.php),
[`docs/modules/forestheal.md`](../../docs/modules/forestheal.md).
