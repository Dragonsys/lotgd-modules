# DK Resets: Align/Gems

`resets.php` · **Category:** Administrative · **Version:** 4.0.1 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
On each dragon kill the player keeps only a share of their gems (`percentgems` percent, 50 by default, rounded) and is
told how many were lost. When the alignment module is active it can also reset the player's alignment to a set value,
or pull it a percentage of the way back toward neutral (45).

## Installing on Resurrection
1. Unzip `resets.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `resets.php` in
   `modules/` and this README in `docs/resets/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `resets` 4.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'resets'` to `resurrection_bundled_modules()` and
   `'resets' => '4.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| resetalignment | Neither / Reset / Adjust alignment at a dragon kill | enum | 0 (Neither) |
| resetalignto | If Reset: value to set alignment to | int | 45 |
| improvealign | If Adjust: percent to move alignment toward 45 | range 1-100 | 50 |
| percentgems | Percent of gems kept after a dragon kill | range 0-100 | 50 |

## Changes from the original
- Version raised from 3.1 to 4.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 4.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/resets/resets.zip>). Nothing else changed from the tested 4.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast the settings, the alignment preference and the player's gems to integers before arithmetic (a `''` setting is a
  TypeError in PHP 8 arithmetic), and cast the rounded gem count and new alignment to integers (`round()` returns a
  float; a float stored as gems raises a deprecation later).
- Gems (unsigned in the database) cannot go negative: the kept count is a 0-100 percent of the player's gems.
- Removed the stray extra backtick at the start of the gem message (it printed a literal `` ` ``). Text only.

## Limits on Resurrection
- The alignment part needs the `alignment` module, which Resurrection does not have, so only the gem part runs. The
  alignment code is kept unchanged (apart from the casts) for a server that adds that module.
- Kept as in the original: Adjust mode is wrong for players below 45 (an evil player is flipped to the good side of
  neutral instead of moved toward 45). It never runs here, since the alignment module is missing.

## Original
The unconverted module and its documentation: [`classic-lotgd/resets.php`](../../classic-lotgd/resets.php),
[`docs/modules/resets.md`](../../docs/modules/resets.md).
