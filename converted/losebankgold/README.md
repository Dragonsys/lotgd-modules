# Lose Bank Gold

`losebankgold.php` · **Category:** Forest Specials · **Version:** 4.0.1 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with no choices: the player is knocked out from behind, and an impostor wearing their face withdraws
some of their bank gold. Either a percentage of the balance (default 5%) or a random amount between two limits
(capped at the balance) is taken; nothing is taken from an empty or negative balance. The player is told by a
Ye Olde Mail from "Bank Management" or directly in the event text, and the loss is written to the debug log.

## Installing on Resurrection
1. Unzip `losebankgold.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `losebankgold.php` in `modules/` and this README in `docs/losebankgold/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `losebankgold` 4.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'losebankgold'` to `resurrection_bundled_modules()` and
   `'losebankgold' => '4.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| losegold | enum Percentage / Amount | Lose a percentage or an amount of bank gold | Percentage |
| percentage | range 0–100 | Percentage of bank gold to lose | 5 |
| numberlow | int | Minimum amount of gold to lose | 100 |
| numberhigh | int | Maximum amount of gold to lose | 1000 |
| inform | enum YoM / In Event | Tell the player by Ye Olde Mail or in the event | YoM |

No player preferences.

## Changes from the original
- Version raised from 3.0 to 4.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 4.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/losebankgold/losebankgold.zip>). Nothing else changed from the tested 4.0.
- Added the entry guard; removed the closing `?>`.
- The settings are read as integers (`get_module_setting()` returns strings; an empty one would be a TypeError in
  PHP 8 arithmetic), and the gold lost is cast to an integer (`round()` and `e_rand()` return floats).

## Limits on Resurrection
- The Ye Olde Mail notice is sent with the game's own `systemmail()` (sender 0), which Resurrection keeps; it is
  in-game mail, not email (the game may send its usual new-mail notice if the player asked for one).
- As in the original, the "ALL YOUR GOLD" wording is chosen by comparing the loss with the balance *after* the loss,
  so it shows when the loss equals what is left rather than when the account was emptied. Left as it was.
- `goldinbank` is a signed column, so it is not affected by the strict-MariaDB unsigned rule; the loss never exceeds
  the balance anyway.

## Original
The unconverted module and its documentation: [`classic-lotgd/losebankgold.php`](../../classic-lotgd/losebankgold.php),
[`docs/modules/losebankgold.md`](../../docs/modules/losebankgold.md).
