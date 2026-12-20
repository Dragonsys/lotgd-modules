# Calendar

`calendar.php` · **Category:** General · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Keeps an in-game calendar with its own month and weekday names. Each game day the date advances (months roll over
after `dayspermonth`, years after `monthsperyear`, weekdays cycle through `daysperweek`). Players are told the date
on their new day, and a passerby mentions it in the village description. On first install it picks a random date.
Admins can change the date in the module's settings; the month and weekday names follow.

## Installing on Resurrection
1. Unzip `calendar.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `calendar.php` in `modules/` and this README in `docs/calendar/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `calendar` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'calendar'` to `resurrection_bundled_modules()` and
   `'calendar' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| monthsperyear | Months per year (1–15) | 13 |
| dayspermonth | Days per month (20–50) | 30 |
| daysperweek | Days per week (1–10) | 8 |
| curMonth | Current month (1–15) | random on install |
| curMonthName | Name of current month (view only) | derived |
| curDay | Current day of month (1–50) | random on install |
| curWkday | Current weekday | random on install |
| curWkdayName | Name of current weekday (view only) | derived |
| curYear | Current year | random on install |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/calendar/calendar.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- `curMonth`, `curDay` and `curYear` had an empty default, which does not fit their `range`/`int` types; they now
  default to 1. The game stores those defaults before the module's install runs, so the install checks whether the
  stored month name is empty (it has no default): a first install picks a random date and a reinstall keeps the current
  one. (Checking `curMonth` instead, as the conversion first did, never fired, and the village showed "today is , 1 in
  the year 1" until the first daily maintenance.)
- The daily advance casts the stored day, month, year and weekday (and the limits) to integers: `++` on an empty
  string is deprecated in PHP 8.3 and comparisons on text are unreliable.
- A village that supplies its own `calendar` text without a `schemas` entry no longer causes an undefined-key error.

## Limits on Resurrection
- `newday-runonce` runs from Resurrection's daily maintenance; the date advances once per game day as before.
- The empty `calendar_runevent()` and `calendar_run()` functions are unused (as in 1.1.2).
- Install picks the random date within 13 months, 30 days and 8 weekdays whatever the settings say (as in 1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/calendar.php`](../../classic-lotgd/calendar.php),
[`docs/modules/calendar.md`](../../docs/modules/calendar.md).
