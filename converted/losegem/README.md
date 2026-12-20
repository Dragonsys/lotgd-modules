# Lose Gems

`losegem.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Kevin Hatfield - Arune, modified by DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with no choices: the player trips, falls down a cliff and loses some gems. Depending on a setting the
loss is a percentage of the gems carried (default 5%, rounded) or a fixed number (default 2, capped at what the player
has). The text says whether nothing, one gem, several or all of them were lost, and the loss goes to the debug log.

## Installing on Resurrection
1. Unzip `losegem.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `losegem.php`
   in `modules/` and this README in `docs/losegem/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `losegem` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'losegem'` to `resurrection_bundled_modules()` and
   `'losegem' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| losegem | enum Percentage / Number | Lose a percentage or a number of gems | Percentage |
| percentage | range 0–100 | Percentage of gems to lose | 5 |
| number | int | How many gems to lose | 2 |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/losegem/losegem.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- The settings are read as integers, and the percentage loss is cast to an integer (`round()` returns a float).
- The gem count is kept at 0 or more when the loss is taken (`gems` is unsigned on strict MariaDB). The loss could not
  exceed the gems carried anyway, so nothing changes in play.

## Limits on Resurrection
- None known. The text still reads "Luckily youlived" (missing space), as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/losegem.php`](../../classic-lotgd/losegem.php),
[`docs/modules/losegem.md`](../../docs/modules/losegem.md).
