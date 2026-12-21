# Drowning Villager

`drowning.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Eth

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event, at most once a day, where the player finds a villager drowning in a lake. Saving them usually gives a
small reward (a charm point, a gem, a forest fight or a small sack of gold) and a news line, but with `drownchance`%
the player drowns and loses all gold on hand. Refusing costs a forest fight and sometimes a charm point. With the
alignment module active, rescuing raises the player's alignment and refusing lowers it.

## Installing on Resurrection
The `drowning/` folder holds only the original's readme. For the alignment effects, install
the converted Alignment Core module (`alignment`) as well; without it the event works and skips them.

1. Unzip `drowning.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `drowning.php` in `modules/`, the `drowning/` folder in `modules/` and this README in `docs/drowning/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `drowning` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'drowning'` to `resurrection_bundled_modules()` and
   `'drowning' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| findchance | Chance of encountering the villager | int | 100 |
| drownchance | Chance the player drowns during the rescue | range 0-100, step 5 | 15 |
| aligngood | Alignment points for rescuing (needs alignment) | int | 1 |
| alignbad | Alignment points lost for refusing (needs alignment) | int | 1 |

| Preference | Description | Type | Default |
|---|---|---|---|
| rescued | Met the villager today | bool | 0 |

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/drowning/drowning.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- `switch($type){ case forest: ...}` used the bare word `forest`, an undefined constant (a fatal error on PHP 8). It is
  now the string `"forest"`. `$from` is always set to `forest.php?` (it was set only for the forest).
- The forest event chance was computed (`require_once(...); return drowning_test();`), which Resurrection refuses at
  runtime. The event is now registered with the plain chance `"return 100;"`, and a new `collect-events` hook gives
  it, on every draw, the chance `drowning_test()` gave in 1.1.2: the `findchance` setting (kept within 0-100, as the
  game keeps every event chance), or 0 once the player met the villager today. It then shares the draw out among the
  events again exactly as the game's `module_collect_events()` does. An event the game has blocked stays at 0.
- Alignment stays optional: only while the alignment module is active, the event loads `modules/alignment/func.php`
  and calls `align()` (+`aligngood` on a rescue, -`alignbad` on a refusal), in place of 1.1.2's read-add-write of the
  `alignment` pref (which fails on PHP 8 when the stored value is text such as "none").
- The optional Alternate Currency reward: its SQL now passes the random seed as a bound parameter, and when that module
  has no currency row the reward falls back to the gold sack instead of failing on a missing row. The quantity and
  currency pref are cast to integers.
- Settings and prefs are cast to integers before they are compared or used in arithmetic; `newday` and the event name
  the module in `set_module_pref()`.
- Refusing can no longer take charm below 0 (unsigned column).

## Limits on Resurrection
- The event chance shown in the module's event list is the registered 100; the chance actually used is `findchance`
  (or 0 after the villager was met today), set by the `collect-events` hook.
- The Alternate Currency (`altcurrency`) reward needs that module, which Resurrection does not have and which is not
  converted; without it the player gets 100-300 gold, as in the original.
- As in the original, drowning does not set the once-a-day flag, so a player who drowned can meet the villager again
  after resurrection the same day. The drowning is the module's own death (all gold lost, a "View News" link), not the
  forest's.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/drowning.php`](../../classic-lotgd/drowning.php),
[`classic-lotgd/drowning/`](../../classic-lotgd/drowning/), [`docs/modules/drowning.md`](../../docs/modules/drowning.md).
