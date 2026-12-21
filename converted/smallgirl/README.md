# Small Girl

`smallgirl.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small forest event: a lost girl asks to be walked back to the village. Walking her costs a turn; a player with
fewer than 3 gems always gets a gem, others get a gem 1 time in 10, +1 charm and +1 hitpoint 1 time in 10, otherwise
nothing. Leaving her gets the player hit by a rock: -1 charm and hitpoints cut to 95%.

## Installing on Resurrection
1. Unzip `smallgirl.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `smallgirl.php` in `modules/` and this README in `docs/smallgirl/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `smallgirl` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'smallgirl'` to `resurrection_bundled_modules()` and
   `'smallgirl' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/smallgirl/smallgirl.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- Walking her no longer takes turns below 0, and the rock no longer takes charm below 0 (both columns are unsigned on
  strict MariaDB, so a negative value stops the page). A player with no turns left still can walk her, as before;
  1.1.2 on non-strict MySQL stored the -1 as 0 anyway.
- The 95% hitpoints are rounded to an integer (PHP 8 deprecation for a float stored as an int).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/smallgirl.php`](../../classic-lotgd/smallgirl.php),
[`docs/modules/smallgirl.md`](../../docs/modules/smallgirl.md).
