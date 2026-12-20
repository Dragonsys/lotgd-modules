# Mount Age

`mountage.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Enhas

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Mounts grow older by one day at each of the player's new days. From `ageweak` days on there is a 1-in-5 chance each new
day that the mount is dazed (its buff lasts half as many rounds that day); from `agedie` days on there is a 1-in-10
chance each new day that it dies of old age, and the player loses a quarter of the day's forest fights. Buying a
different mount starts its age at 0. A prize mount from the `prizemount` module never ages.

## Installing on Resurrection
1. Unzip `mountage.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `mountage.php` in `modules/` and this README in `docs/mountage/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mountage` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mountage'` to `resurrection_bundled_modules()` and
   `'mountage' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| ageweak | Game days after which mounts can weaken | 75 |
| agedie | Game days after which mounts can die | 200 |
| prizemountid | ID of the prize mount (filled in automatically, view only) | (blank) |

| Preference | Description | Default |
|---|---|---|
| mountage | Age of the current mount | 0 |
| agebackup | Backup age used around the prize mount (view only) | (blank) |
| oldmountid | ID of the mount being tracked (view only) | (blank) |

## Changes from the original
- Version raised from 1.06 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mountage/mountage.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Settings, preferences and the mount ids are read as integers. This keeps PHP 5's loose number comparisons (on PHP 8
  `0 != ''` is true, which would reset the age bookkeeping wrongly) and stops `''` reaching arithmetic or `++`.
- The forest fights lost when a mount dies are rounded to an integer before they are subtracted (float-to-int
  deprecation); turns still never go below 0.
- The dazed mount's buff rounds are halved only when the player has a mount buff with a numeric `rounds` value, and
  are stored as an integer (an undefined key or a non-numeric value would end the page).

## Limits on Resurrection
- The `prizemount` module is not part of Resurrection; without it every mount ages, as the original does when that
  module is not active.
- As in the original, the age bookkeeping and the `prizemountid` write run on every hook call, and the player gets no
  warning before the mount weakens or dies.

## Original
The unconverted module and its documentation: [`classic-lotgd/mountage.php`](../../classic-lotgd/mountage.php),
[`docs/modules/mountage.md`](../../docs/modules/mountage.md).
