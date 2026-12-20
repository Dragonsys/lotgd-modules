# Hollow Tree Finds

`hollowtreefind.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Jeffrey Riddle, fixes by Tela

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A short forest event with no choices: the player reaches into a hollow tree. With `gemsgain`% chance they find
`gemsget` gems; otherwise it is a coin toss between a snake bite (losing `turnlose` forest fights) and a handful of
gold (level × `mingold` to level × `maxgold`).

## Installing on Resurrection
1. Unzip `hollowtreefind.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `hollowtreefind.php` in `modules/` and this README in `docs/hollowtreefind/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `hollowtreefind` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'hollowtreefind'` to
   `resurrection_bundled_modules()` and `'hollowtreefind' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| gemsgain | range 0–100 | Chance (%) to gain gems (otherwise lose turns or gain gold) | 25 |
| gemsget | range 1–25 | Gems received | 3 |
| turnlose | range 1–5 | Forest fights lost to the snake | 2 |
| mingold | range 0–50 | Minimum gold to find (multiplied by level) | 10 |
| maxgold | range 20–150 | Maximum gold to find (multiplied by level) | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/hollowtreefind/hollowtreefind.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The settings are read as integers and the gold found is cast to an integer.
- **Bug fix (changes behaviour):** a player with fewer forest fights than `turnlose` was told "You have lost all of
  your remaining turns", but `$session['user']['turns']==0;` was a comparison, not an assignment, and the full amount
  was then subtracted anyway, so turns went negative (which strict MariaDB refuses, killing the page). It is now an
  assignment and the loss is floored at 0, so the player loses exactly their remaining turns, as the message says.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/hollowtreefind.php`](../../classic-lotgd/hollowtreefind.php),
[`docs/modules/hollowtreefind.md`](../../docs/modules/hollowtreefind.md).
