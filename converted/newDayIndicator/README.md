# New Day Indicator

`newDayIndicator.php` · **Category:** Quality of Life · **Version:** 2.0.1 · **Author:** Joshua Ecklund, Stephen Kise

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a countdown to the next game day after the clock line in the village description: "That means a new day is in
HHh MMm SSs!". Line breaks in the clock text are replaced by spaces.

## Installing on Resurrection
1. Copy `newDayIndicator.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `newDayIndicator` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'newDayIndicator'` to `resurrection_bundled_modules()` and
   `'newDayIndicator' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0.0 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newDayIndicator/newDayIndicator.zip>). Nothing else changed from the tested 2.0.0.
- Added the entry guard (the original had no closing `?>`).
- The clock text from the `villagetext` hook is read with a default, so a missing entry is no fatal notice.

## Limits on Resurrection
- The module name has capitals (`newDayIndicator`). Resurrection's `runmodule.php` accepts such names; keep the case
  exactly in `bundled_modules.php`.
- The countdown is formatted with the server's time zone, as in the original: on a server not set to UTC with
  daylight saving the hours can be off (the doc's Notes).
- The original's `debug()` line stays: staff with debug output on see the minutes in the debug output.

## Original
The unconverted module and its documentation: [`classic-lotgd/newDayIndicator.php`](../../classic-lotgd/newDayIndicator.php),
[`docs/modules/newDayIndicator.md`](../../docs/modules/newDayIndicator.md).
