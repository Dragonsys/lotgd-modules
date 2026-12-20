# Mushroom Strength

`mushstrength.php` · **Category:** RPGSL · **Version:** 2.0.2 · **Author:** RPGSL

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: a tired player finds a mushroom patch and may take a bite or leave it. A bite is a coin flip: either a
full heal and +1 attack, or -1 attack; either way it costs a forest turn if the player has one. Leaving does nothing.
The attack change lasts until the next dragon kill. It is the original of the later Mushroom Forest Event
(`mushrooms`); do not run both.

## Installing on Resurrection
1. Unzip `mushstrength.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `mushstrength.php` in `modules/` and this README in `docs/mushstrength/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mushstrength` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mushstrength'` to `resurrection_bundled_modules()` and
   `'mushstrength' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mushstrength/mushstrength.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 removes the line `$session['user']['attack']=$session['user']['attack'];` from the "bite" step, which assigned the attack value to itself (a SonarQube finding). Behavior is unchanged. Nothing else changed from 2.0.1.
- Added the entry guard and dropped the closing `?>`.
- The bad bite lowers attack only while it is above 0, because `attack` is an unsigned column on strict MariaDB (a
  negative value would stop the page). 1.1.2 on non-strict MySQL stored 0 in that case anyway.

## Limits on Resurrection
- The `changesetting` hook is registered but never handled (as in 1.1.2); it is harmless and kept.
- After a bite the event adds no links, so the forest ends the event and shows its normal page (as in 1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/mushstrength.php`](../../classic-lotgd/mushstrength.php),
[`docs/modules/mushstrength.md`](../../docs/modules/mushstrength.md).
