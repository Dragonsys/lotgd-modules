# mysteriousfighter

`mysteriousfighter.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** ThriceBornPhoenix

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A comic forest event parodying the 8-bit Theater web comic: a dim fighter in red armour is looking for his lost
friends. The player can escape, or talk to him and offer to help. Helping rolls one of six outcomes: a thief takes
some gold, a red mage gives 4% more experience, a black mage may halve the player's hitpoints, a white mage or a
black belt gives a 10-round buff ("Protect" or "Counter"), the player gets lost and loses a forest turn, or a villain
runs past and nothing happens.

## Installing on Resurrection
1. Unzip `mysteriousfighter.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `mysteriousfighter.php` in `modules/` and this README in `docs/mysteriousfighter/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mysteriousfighter` 1.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'mysteriousfighter'` to
   `resurrection_bundled_modules()` and `'mysteriousfighter' => '1.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.85 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mysteriousfighter/mysteriousfighter.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard; dropped the closing `?>`.
- The experience bonus (x1.04) and the halved hitpoints are rounded to integers (they were floats; 1.1.2's MySQL
  rounded them when saving, which is what the rounding now does).
- The lost forest turn is taken only if the player has one. Turns are an unsigned column: strict MariaDB refuses a
  negative value and the page dies (1.1.2 on non-strict MySQL stored 0).
- The specialty "uses" values in the (disabled) skills branch are cast to integers before adding 1, so a missing
  preference (`''`) cannot throw a TypeError on PHP 8. The branch is still dead code, as in the original.
- The Counter buff (`damageshield`) gets an empty `effectnodmgmsg`: Resurrection's training and PvP refuse to start
  while a damage-shield buff lacks one ("Training unavailable"). Empty adds no text, as in the original.

## Limits on Resurrection
- The Red Mage's "teach three specialties" branch never runs (the original's condition is always false); the player
  always gets the experience bonus, as in 1.1.2.
- The event calls `page_header()` again with its own title; this is harmless (it only sets the page title).

## Original
The unconverted module and its documentation: [`classic-lotgd/mysteriousfighter.php`](../../classic-lotgd/mysteriousfighter.php),
[`docs/modules/mysteriousfighter.md`](../../docs/modules/mysteriousfighter.md).
