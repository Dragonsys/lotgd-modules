# Old Bridge

`oldbridge.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player reaches a rickety old bridge over a ravine. Going another way costs a forest turn.
Crossing at level 6 or higher can kill the player (losing 5% experience), leave them at 1 hitpoint with 3% less
experience (and 1 attack point lost if attack is 32 or more), or give 5% more experience. Below level 6 the player is
always saved but loses 2 forest turns.

## Installing on Resurrection
1. Unzip `oldbridge.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `oldbridge.php` in `modules/` and this README in `docs/oldbridge/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `oldbridge` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'oldbridge'` to `resurrection_bundled_modules()` and
   `'oldbridge' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/oldbridge/oldbridge.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The experience changes are cast to integers (`round()` returns a float).
- "Go another way" takes its forest turn only if the player has one. Turns are an unsigned column: strict MariaDB
  refuses a negative value and the page dies (1.1.2 on non-strict MySQL stored 0).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/oldbridge.php`](../../classic-lotgd/oldbridge.php),
[`docs/modules/oldbridge.md`](../../docs/modules/oldbridge.md).
