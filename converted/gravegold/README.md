# Grave Gold

`gravegold.php` · **Category:** Graveyard Specials · **Version:** 2.0 · **Author:** Harry Balzitch

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A graveyard event with no choices: the dead player searches the bodies lying around and finds "many pouches" of gold.
The reward is 2.5 times the gold the player is carrying, added both to gold on hand and to the bank, so for a dead
player (who normally carries no gold) it is usually nothing.

## Installing on Resurrection
1. Copy `gravegold.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'gravegold'` to `resurrection_bundled_modules()` and
   `'gravegold' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
