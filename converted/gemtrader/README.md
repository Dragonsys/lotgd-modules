# The Gem Trader

`gemtrader.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Gary Hartzell

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village special event. If the player has a gem, is between `min_level` and `max_level`, and has met the trader fewer
than `max_times` times today, the trader (default "Don") offers a random `min_gold`–`max_gold` gold for one gem;
**Yes** trades one gem for that gold, **No** ends the event. Otherwise the player finds something in an alley: a gem
(1 in 5), a piece of tin foil (1 in 5), 1 gold (2 in 5) or nothing (1 in 5). The visit counter resets each new day.
Readme: `gemtrader/gemtrader.txt`.

## Installing on Resurrection
1. Unzip `gemtrader.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gemtrader.php` in `modules/`, the `gemtrader/` folder in `modules/` and this README in `docs/gemtrader/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gemtrader` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gemtrader'` to `resurrection_bundled_modules()` and
   `'gemtrader' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, **save its settings** (see
   Limits), then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| gt_name | What is the gem trader's name? | Don |
| max_times | How many times maximum will the gem trader visit? (range 1–5) | (none) |
| min_gold | Minimum gold the trader will offer for a gem (int) | (none) |
| max_gold | Maximum gold the trader will offer for a gem (int) | (none) |
| min_level | Minimum level that a player can be visited (range 1–15) | 1 |
| max_level | Maximum level a player can be visited (range 1–15) | 15 |

| Preference | Description | Default |
|---|---|---|
| times_visited | How many times the player has been visited by the trader today (int) | (none) |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gemtrader/gemtrader.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Settings and the visit-count pref are cast to integers before comparisons, arithmetic and `e_rand()` (an empty value
  is a TypeError in PHP 8); the offer is stored as an integer.
- **Behaviour fix (edge case):** the "Yes" step now checks that the player still has a gem (doc Notes: it did not).
  With none left there is no trade and no gold, instead of the gem count going below zero (which strict MariaDB
  refuses, killing the page). The gold after the trade is also kept at 0 or more in case a negative `min_gold` is set.

## Limits on Resurrection
- As in the original, `max_times`, `min_gold` and `max_gold` have no defaults: until the settings are saved,
  `max_times` reads as 0, so the trader never appears and every trigger gives the alley result (including a free gem
  1 time in 5).
- The event fires in the village with chance 100 and no confirmation step, as in 1.1.2; its Yes/No choices are GET
  links like the bundled events'.

## Original
The unconverted module and its documentation: [`classic-lotgd/gemtrader.php`](../../classic-lotgd/gemtrader.php),
[`classic-lotgd/gemtrader/`](../../classic-lotgd/gemtrader/), [`docs/modules/gemtrader.md`](../../docs/modules/gemtrader.md).
