# Grave Gold

`gravegold.php` · **Category:** Graveyard Specials · **Version:** 2.0.2 · **Author:** Harry Balzitch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A graveyard event with no choices: the dead player searches the bodies lying around and finds "many pouches" of gold.
The reward is a random amount per level (10 to 40 gold by default, times the player's level), added to gold on hand,
and the page says how much was found.

## Installing on Resurrection
1. Unzip `gravegold.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gravegold.php` in `modules/` and this README in `docs/gravegold/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gravegold` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gravegold'` to `resurrection_bundled_modules()` and
   `'gravegold' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| goldmin | Minimum gold found per level | int | 10 |
| goldmax | Maximum gold found per level | int | 40 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gravegold/gravegold.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the reward (issue #171). The original paid 2.5 times the gold on hand into both gold and the bank, so a dead player, who has no gold, got nothing, and a player with gold got it twice. It now pays `e_rand(goldmin, goldmax)` times the player's level into gold on hand only, whatever the player carries, and the text says how much was found. The two new settings above set the range. Nothing else changed from 2.0.1.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.

## Limits on Resurrection
- None known. The event weight is 100, so it fires often in the graveyard; lower the range or the event weight to
  tune it.

## Original
The unconverted module and its documentation: [`classic-lotgd/gravegold.php`](../../classic-lotgd/gravegold.php),
[`docs/modules/gravegold.md`](../../docs/modules/gravegold.md).
