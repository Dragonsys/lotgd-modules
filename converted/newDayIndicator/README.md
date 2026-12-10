# New Day Indicator

`newDayIndicator.php` · **Category:** Quality of Life · **Version:** 2.0.0 · **Author:** Joshua Ecklund, Stephen Kise

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds a countdown to the next game day after the clock line in the village description: "That means a new day is in
HHh MMm SSs!". Line breaks in the clock text are replaced by spaces.

## Installing on Resurrection
1. Copy `newDayIndicator.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'newDayIndicator'` to `resurrection_bundled_modules()` and
   `'newDayIndicator' => '2.0.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0.0 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard (the original had no closing `?>`).
- The clock text from the `villagetext` hook is read with a default, so a missing entry is no fatal notice.

## Limits on Resurrection
- The module name has capitals (`newDayIndicator`). Resurrection's `runmodule.php` accepts such names; keep the case
  exactly in `bundled_modules.php`.
- The countdown is formatted with the server's time zone, as in the original: on a server not set to UTC with
  daylight saving the hours can be off (the doc's Notes).
- The original's `debug()` line stays: staff with debug output on see the minutes in the debug output.

## Original
The unconverted module and its documentation: [`modules/newDayIndicator.php`](../../modules/newDayIndicator.php),
[`docs/modules/newDayIndicator.md`](../../docs/modules/newDayIndicator.md).
