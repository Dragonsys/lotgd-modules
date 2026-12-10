# Grave Gold

`gravegold.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** Harry Balzitch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A graveyard event with no choices: the dead player searches the bodies lying around and finds "many pouches" of gold.
The reward is 2.5 times the gold the player is carrying, added both to gold on hand and to the bank, so for a dead
player (who normally carries no gold) it is usually nothing.

## Installing on Resurrection
1. Copy `gravegold.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gravegold` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gravegold'` to `resurrection_bundled_modules()` and
   `'gravegold' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gravegold/gravegold.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- The reward (gold × 2.5) is rounded to a whole number before it is added, since `gold` and `goldinbank` are integer
  columns (MySQL rounded the stored value the same way in 1.1.2).

## Limits on Resurrection
- As in the original, the reward depends on gold on hand, which dead players usually do not have, and it compounds
  each time the event fires if they do.

## Original
The unconverted module and its documentation: [`modules/gravegold.php`](../../modules/gravegold.php),
[`docs/modules/gravegold.md`](../../docs/modules/gravegold.md).
