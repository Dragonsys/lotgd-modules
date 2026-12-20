# Newbie Paycheck

`newbiepaycheck.php` · **Category:** Newday · **Version:** 2.0.1 · **Author:** Maynard Price

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives low-DK players a daily gold "paycheck" at each new day that shrinks as the character ages, to help new players
start. On the first day of a brand new character a welcome message names the game. Players with at most `dk` dragon
kills and more than `turns` forest turns get level x payment gold, the payment set by age (up to 6, 11, 16 and 21
days); a player with fewer turns is told there is no paycheck after a resurrection.

## Installing on Resurrection
1. Unzip `newbiepaycheck.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `newbiepaycheck.php` in `modules/` and this README in `docs/newbiepaycheck/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `newbiepaycheck` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'newbiepaycheck'` to
   `resurrection_bundled_modules()` and `'newbiepaycheck' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| payment1 | Gold per level per day, age 1-5 (the code uses 1-6) | int | 125 |
| payment2 | Gold per level per day, age 6-10 (the code uses 7-11) | int | 100 |
| payment3 | Gold per level per day, age 11-15 (the code uses 12-16) | int | 75 |
| payment4 | Gold per level per day, age 16-20 (the code uses 17-21) | int | 50 |
| turns | A player with more than this many turns at a new day gets a check | int | 6 |
| gamename | The acronym of the game, shown once to new players | text | LoGD |
| dk | Only players at or below this many DKs get the paycheck | int | 4 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newbiepaycheck/newbiepaycheck.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The settings are cast to integers before they are compared or multiplied (a blank setting is a fatal PHP 8 warning).
- The new gold total is kept at 0 or more (gold is unsigned; only a negative payment setting could go below).
- The `turns` setting's label had a comma in it ("...many turns, he gets a check"), which is the field separator,
  so the rest of the label was read as the type and Resurrection refused the settings page ("Invalid or stale
  settings"). The label is reworded without the comma.

## Limits on Resurrection
- As in the original: the message shows the per-level rate, not the amount paid; the age bands are one day off from
  the setting labels; a resurrection is detected only by the turn count.

## Original
The unconverted module and its documentation: [`classic-lotgd/newbiepaycheck.php`](../../classic-lotgd/newbiepaycheck.php),
[`docs/modules/newbiepaycheck.md`](../../docs/modules/newbiepaycheck.md).
