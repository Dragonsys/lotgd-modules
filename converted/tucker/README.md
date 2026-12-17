# The Tucker Prince

`tucker.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Shannon Brown, based on code by Markus Wienhoefer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A holiday version of the rock-paper-scissors gnome. "Tucker Prince" is added to the tavern section of the village menu in the configured village. The player plays "candy cane, latke, rasgulla" against a dwarf prince; the first to two points wins and ties score nothing. A win pays one gem and the "Tucker Triumph!" attack buff (x1.05 for 30 rounds, or 20 above 10 dragon kills) and ends play for the day. A loss costs 20% of the current hitpoints but gives the "Tucker Feast" attack buff (x1.02 for 15 rounds, or 10 above 10 dragon kills); the player may try again.

## Installing on Resurrection
1. Copy `tucker.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `tucker` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'tucker'` to `resurrection_bundled_modules()` and
   `'tucker' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| tuckerloc | Where the stand appears (village name) | the game's village name |

Preferences: `playedtoday` (won today, 0), `playerpoints` and `princepoints` (points in the current game, 0).

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/tucker/tucker.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing tag.
- The `location` setting type is not supported, so `tuckerloc` is a text setting that defaults to the village name. The `changesetting` hook still moves it when the village is renamed.
- Starting a game and each of the three weapon buttons are now POST forms with action tokens, because they change preferences, gems, hitpoints and buffs. A weapon page opened by address shows the weapon and changes nothing; a stale form, a double press, a forged post and a form pressed after the day rolled over are refused.
- "Has the player won today?" is checked again inside the game, so a form kept open after a win cannot win a second gem.
- Hitpoints are rounded to whole numbers, and the preferences are cast to numbers.
- Removed an unused variable.

## Limits on Resurrection
- A loss does not end play for the day, as in the original, so a player can keep playing until they win their one gem.
- The original's flavour texts and comments that do not match the win table are left as they were.

## Original
The unconverted module and its documentation: [`modules/tucker.php`](../../modules/tucker.php),
[`docs/modules/tucker.md`](../../docs/modules/tucker.md).
