# Donation points for DKs

`dkdonationreward.php` · **Category:** Rewards · **Version:** 2.0.1 · **Author:** Qwyxzl

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives players free donation points every N dragon kills. When a player kills the dragon and their dragon-kill count is a
multiple of `dks` (default every 10th kill), `numpoints` (default 100) is added to their donation points, and the
`message` setting is shown on the dragon-kill page.

## Installing on Resurrection
1. Unzip `dkdonationreward.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dkdonationreward.php` in `modules/` and this README in `docs/dkdonationreward/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dkdonationreward` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'dkdonationreward'` to
   `resurrection_bundled_modules()` and `'dkdonationreward' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| dks | Number of dragon kills between rewards, minimum 1 (int) | 10 |
| numpoints | Number of donation points given as a reward (int) | 100 |
| message | Message shown when the reward is given (text) | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dkdonationreward/dkdonationreward.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The `dks` setting's label had a comma in it ("... between rewards, minmum of 1."), so the setting's type was read as
  "minmum of 1." and Resurrection would refuse the whole settings form. The label is now "Number of Dragon Kills between
  rewards (minimum of 1)." and the type is `int` as intended.
- Cast the dragon-kill count and the settings to integers (a blank setting would be a TypeError in PHP 8).
- The new donation total is kept at 0 or more, because `donation` is unsigned on strict MariaDB (only a negative
  `numpoints` could reach that).

## Limits on Resurrection
- The points go into `donation` (the lifetime total), so they cannot be told apart from real donations (as in 1.1.2).
- With an empty `message`, blank lines are still printed (as in 1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/dkdonationreward.php`](../../classic-lotgd/dkdonationreward.php),
[`docs/modules/dkdonationreward.md`](../../docs/modules/dkdonationreward.md).
