# Butter Cup

`buttercup.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tiny forest event with no choices: the player dozes off among honeysuckle and buttercups. A player below maximum
hitpoints wakes refreshed with 5 more hitpoints; a player at full health loses one forest fight to the nap.

## Installing on Resurrection
1. Unzip `buttercup.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `buttercup.php` in `modules/` and this README in `docs/buttercup/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `buttercup` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'buttercup'` to `resurrection_bundled_modules()` and
   `'buttercup' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/buttercup/buttercup.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The forest fight is taken only if the player has one left. Turns are an unsigned column: 1.1.2 on a non-strict MySQL
  stored the original's -1 as 0, but Resurrection's strict MariaDB refuses a negative value and the page dies. A player
  with no turns left still sees the message and keeps 0, as in 1.1.2.

## Limits on Resurrection
- The +5 heal is still not capped, so a player 1-4 HP below maximum ends slightly above it (as in the original).
- The install and uninstall messages print on the Modules page, as in 1.1.2.

## Original
The unconverted module and its documentation: [`classic-lotgd/buttercup.php`](../../classic-lotgd/buttercup.php),
[`docs/modules/buttercup.md`](../../docs/modules/buttercup.md).
