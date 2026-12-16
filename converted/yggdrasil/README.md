# Yggdrasil - The Tree Of Life

`yggdrasil.php` · **Category:** Valhalla Specials · **Version:** 2.0.1 · **Author:** Chris Vorndran (Ramius Crystals), Kalisiin modifications

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A gem sink. A "Yggdrasil, The Tree of Life" link in the Market Street section of the chosen village lets a player with
at least one gem offer one to Odin for favour (`deathpower`), up to `max` times a day (default 3). Each offering takes a
gem and gives a random favour amount from the `range` setting (default 5-20); with `take` on it also costs `amnt` forest
fights (alive) or grave fights (dead). Declining makes Odin spit at the player's shadow, with no effect. The daily count
resets at each new day. It was written for the Valhalla pack and runs on its own.

## Installing on Resurrection
1. Copy `yggdrasil.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `yggdrasil` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'yggdrasil'` to `resurrection_bundled_modules()` and
   `'yggdrasil' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| take | Take torments/turns in exchange for favour | bool | 0 |
| amnt | How many torments/turns (only used if the above is on) | int | 1 |
| max | How many gems can be given daily | int | 3 |
| range | Favour range, written as x-y | string, 15 | 5-20 |
| where | Where it exists (village name) | string, 25 | the server's village name |

| Preference | Description | Type | Default |
|---|---|---|---|
| times | Offerings made today | int | 0 |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/yggdrasil/yggdrasil.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`; added `require_once("lib/http.php")`, `lib/villagenav.php`.
- `where` was a `location` setting, a type Resurrection refuses (the module could not be configured); it is now a
  `string` holding the village name, with the same default.
- `range` was declared `int` with the default `5-20`, which is not a whole number (a default must fit its type, so the
  module could not be configured); it is now a `string`. Its value is read with a pattern (`low-high`, either order);
  anything else falls back to 5-20 instead of reading a missing array element.
- The `amnt` label held `<br>` and colour codes, and the note's label held colour codes; both are plain text now (a
  setting label must not).
- **Giving the gem is a POST.** 1.1.2 took the gem and gave the favour on the GET of `op=exchange&d=yes`. "Give Gem" is
  now a button in a form with the game's one-use action token; the exchange runs in `resurrection_player_mutation()` (the
  player's account and preference row locked). "Offer Gem" and "Don't Give Gem" stay links (they change nothing). A GET
  of the giving address (a reload, a kept page) only shows the offer again. A press from a page loaded before the day
  rolled over is refused ("You did not give a gem. Nothing was changed.") with a link back to the tree.
- The gem count and the daily limit are checked again when the form is sent (the original's `op=exchange` did not; the
  doc's Notes). Without that a replayed link could take a gem the player did not have (gems is an unsigned column).
- With `take` on, forest fights or grave fights are taken only down to 0 (unsigned columns; 1.1.2 stored a negative
  number, which strict MariaDB refuses). The text still says the `amnt` that was set.
- Settings and the preference are read as whole numbers, favour is a whole number, and the favour log line is built
  with `sprintf()`.
- The village link, the changesetting hook and the village hook read their arguments with defaults (`?? ''`) and name
  the module in every `get_module_setting()`/`set_module_pref()`.
- The front page and the offer page begin a due new day with `resurrection_checkday_on_rollover()` (the daily count is
  reset by the new day; the original never called `checkday()`).
- A dead player gets "Return to Valhalla" only when a Valhalla module is active; otherwise the usual "Return to the
  Shades" link. (A dead player cannot reach the village link, so this only matters if another module links here.)

## Limits on Resurrection
- Resurrection has no Valhalla module; the "Return to Valhalla" link (`runmodule.php?module=valhalla&op=enter`) is used
  only if one is active.
- The text reads "begin to walk you." (a typo in the original) and is kept.
- The favour is added to `deathpower`, which Resurrection keeps as the favour with Ramius.

## Original
The unconverted module and its documentation: [`modules/yggdrasil.php`](../../modules/yggdrasil.php),
[`docs/modules/yggdrasil.md`](../../docs/modules/yggdrasil.md).
