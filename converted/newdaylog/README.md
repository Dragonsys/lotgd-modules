# Newday Log

`newdaylog.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
At every player new day (hook priority `INT_MAX`, so after the other new-day modules) it writes a line to the debug
log with the player's name, level, dragon kills, gold, gems, max hitpoints, weapon damage, armor defense, favor and
mount id, to help staff trace cheating or bugs.

## Installing on Resurrection
1. Copy `newdaylog.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `newdaylog` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'newdaylog'` to `resurrection_bundled_modules()` and
   `'newdaylog' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newdaylog/newdaylog.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Removed the colour code from the author (`` `2Oliver Brendel ``): Resurrection shows the author as plain escaped text.
- The player's name is passed to `sanitize()` as a string.
- The `newday` hook's priority was `INT_MAX` (4294967295), which the hooks table's signed `INT` column refuses on
  a strict database (install failed); it is now 2147483647, the largest it holds, so the hook still runs last.

## Limits on Resurrection
- One debug log row per player new day, as before; prune the debug log on busy servers.

## Original
The unconverted module and its documentation: [`classic-lotgd/newdaylog.php`](../../classic-lotgd/newdaylog.php),
[`docs/modules/newdaylog.md`](../../docs/modules/newdaylog.md).
