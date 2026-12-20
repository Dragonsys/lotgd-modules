# Old Hag

`oldhag.php` · **Category:** Forest Specials · **Version:** 3.0.1 · **Author:** Gary Hartzell

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: an ugly old hag asks for a gem in exchange for making the player feel better. With a gem, the player
is healed to full, or, if already at full health, gains one maximum hitpoint. Without a gem she strikes the player
and their hitpoints drop to 1. Refusing makes her vanish.

## Installing on Resurrection
1. Unzip `oldhag.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `oldhag.php` in
   `modules/` and this README in `docs/oldhag/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `oldhag` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'oldhag'` to `resurrection_bundled_modules()` and
   `'oldhag' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
Added in the conversion (the original had none); the default keeps the original's behaviour.

| Setting | Description | Type | Default |
|---|---|---|---|
| perday | How many times a player can meet the hag each day (0 for no limit) | int | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| met | Times the hag was met today | int | 0 |

## Changes from the original
- Version raised from 2.0 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/oldhag/oldhag.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- `$session[user][gems]`, `$session[user][maxhitpoints]` and `$session[user][hitpoints]` used bare words as array keys,
  undefined constants (a fatal error on PHP 8, so giving a gem stopped the page). They are now quoted keys.
- The event chance was computed (`return (is_module_active('cities')?0:100);`), which Resurrection refuses at runtime.
  Resurrection has no Cities module, so the event is registered with the plain chance `"return 100;"`, what the
  original gave without Cities.
- **Daily limit.** The original has no repeat limit: at full health every meeting trades a gem for a permanent (until
  the dragon kill) maximum hitpoint. A new setting, `perday`, can limit how often a player meets her each day; its
  default, 0, keeps the original's unlimited behaviour. A meeting is counted when she appears (pref `met`, reset at
  the new day), and a new `collect-events` hook gives the event 0 once the limit is reached (it shares the draw out
  among the events again exactly as the game's `module_collect_events()` does; an event the game has blocked stays
  at 0).

## Limits on Resurrection
- With the default setting there is no limit on repeat meetings, as in the original.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/oldhag.php`](../../classic-lotgd/oldhag.php),
[`docs/modules/oldhag.md`](../../docs/modules/oldhag.md).
