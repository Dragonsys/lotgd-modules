# Donation points for DKs

`dkdonationreward.php` · **Category:** Rewards · **Version:** 2.0 · **Author:** Qwyxzl

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Gives players free donation points every N dragon kills. When a player kills the dragon and their dragon-kill count is a
multiple of `dks` (default every 10th kill), `numpoints` (default 100) is added to their donation points, and the
`message` setting is shown on the dragon-kill page.

## Installing on Resurrection
1. Copy `dkdonationreward.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'dkdonationreward'` to `resurrection_bundled_modules()`
   and `'dkdonationreward' => '2.0'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php`. A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| dks | Number of dragon kills between rewards, minimum 1 (int) | 10 |
| numpoints | Number of donation points given as a reward (int) | 100 |
| message | Message shown when the reward is given (text) | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/dkdonationreward.php`](../../modules/dkdonationreward.php),
[`docs/modules/dkdonationreward.md`](../../docs/modules/dkdonationreward.md).
