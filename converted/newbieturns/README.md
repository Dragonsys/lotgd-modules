# Newbie Turns

`newbieturns.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives players extra forest fights during their first days since their last dragon kill, tapering off each day. With the
defaults the player gets 20 extra the first day, then 2 fewer each day until the tenth day.

## Installing on Resurrection
1. Unzip `newbieturns.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `newbieturns.php` in `modules/` and this README in `docs/newbieturns/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `newbieturns` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'newbieturns'` to `resurrection_bundled_modules()` and
   `'newbieturns' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| extraturns | How many extra turns per day | 20 |
| extradays | For how many days | 10 |

| Preference | Description | Default |
|---|---|---|
| yesterday | Turns to grant at the next new day | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newbieturns/newbieturns.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Settings, the preference and the player's age are read as integers (`''` in arithmetic is a TypeError on PHP 8).
- The next day's grant is rounded to a whole number (an odd `extraturns` gave fractions such as 17.5, which made the
  forest fights a float; MySQL rounded them when storing, so rounding keeps the same result).
- Forest fights are kept at 0 or more after the grant: with `extradays` above 10 the grant turns negative (a bug listed
  in the doc's Notes) and strict MariaDB refuses a negative value in the unsigned `turns` column.

## Limits on Resurrection
- As in the original: it applies after every dragon kill (age resets), also on resurrection new days; the taper always
  divides by 10, so an `extradays` above 10 gives a full grant again and then takes turns away (now never below 0);
  and it prints `debug()` lines, which only staff with debug output see.

## Original
The unconverted module and its documentation: [`classic-lotgd/newbieturns.php`](../../classic-lotgd/newbieturns.php),
[`docs/modules/newbieturns.md`](../../docs/modules/newbieturns.md).
