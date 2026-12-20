# Peer Pressure

`peerpressure.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Red Yates

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Pushes players who sit at level 15 for too long into fighting the Green Dragon. The module counts the new days a
player spends at level 15 (it resets to 0 on any new day not at level 15). Once the player has spent `daysfree` days
there, the village event has chance 100 for that player: it posts a news line, the villagers carry the player to the
mouth of the dragon's cave, and the only choice is "Enter the cave", which opens the game's normal dragon fight
without its cave intro. The player also gets the "Heroic Valor" buff for 20 rounds, attack and defence multiplied by
1 + (days at level 15 / 100).

## Installing on Resurrection
1. Unzip `peerpressure.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `peerpressure.php` in `modules/` and this README in `docs/peerpressure/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `peerpressure` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'peerpressure'` to `resurrection_bundled_modules()` and
   `'peerpressure' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| daysfree | Days at level 15 before the player is a potential victim | int | 2 |

| Preference | Description | Type | Default |
|---|---|---|---|
| dayspast | New days spent at level 15 (0 on any new day below it) | int | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/peerpressure/peerpressure.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Event chance.** 1.1.2 registered the village event with a computed chance
  (`require_once(...); return peerpressure_victimtest();`), which Resurrection refuses at runtime. It is now
  registered with `"return 100;"`, and a `collect-events` hook gives the event, on every draw, the chance
  `peerpressure_victimtest()` gives (100 for a level-15 player with at least `daysfree` days at level 15, else 0),
  then shares the draw out among the events again as the game's `module_collect_events()` does. A blocked event
  stays at 0.
- **Starting the dragon fight on Resurrection.** The event links to the game's own route, `dragon.php?nointro=1`, as
  before. Resurrection's cave refuses to begin while an event is pending (`specialinc` must be empty), and the original
  kept `specialinc` set through the fight so that the event came back until the dragon fight was over. The event now
  ends on its own page (`specialinc` cleared), so "Enter the cave" opens the cave's "Confront the Green Dragon" form,
  and the fight runs on the dragon route as any dragon fight (POST rounds, its own win and death).
- **No trap for the wrong player.** Before the villagers grab anyone, the event checks again that the player is level
  15 or more, alive, with hitpoints above 0 and no fight stored, the same things the cave checks before it begins.
  Anyone else only hears villagers whispering and the event ends with the village's links.
- The `battle-defeat` hook is kept as a safety net (it clears a pending `module:peerpressure` event after a lost
  dragon fight); it now checks that the battle options exist before reading their type.
- The check of the player's location against the forest towns listed by the `validforestloc` hook (the doc's Notes
  list a bug here) compared the town names to the list's values; the list is keyed by town name, as the game's own
  forest check reads it. It now compares the keys. With no Cities module the bundled race modules leave that list empty, so the player is never moved.
- Settings and prefs are cast to whole numbers (they are stored as text), and the module is named in every
  `get_module_pref()`/`set_module_pref()`/`get_module_setting()`.
- The buff's attack and defence use the whole-number day count.

## Limits on Resurrection
- **No hold on the player.** 1.1.2 kept the event pending, so after leaving and signing in again the player met the
  villagers once more until they entered the cave. Resurrection's cave cannot be entered while an event is pending, so
  that pending event is gone. What remains is that the event's page offers only "Enter the cave" (the game's
  navigation check keeps the player on that page), and that the event keeps its chance of 100 for a level-15 player
  past `daysfree` days, so it comes up again whenever the village rolls a random event. A player who signs out on the
  event's page may therefore reach the village normally for a while.
- The cave link goes to the `dragonplace` module's cave if that module is active, as in the original; Resurrection
  has no such module, so it goes to `dragon.php?nointro=1`.
- Only the village event exists; the module never moved a player to another town on Resurrection, because that needs
  forest towns from the Cities module (the bundled race modules answer the `validforestloc` hook only while Cities is active).
- The Run in the dragon's cave never succeeds on Resurrection ("The creature's tail blocks the only exit"); this
  event does not offer to flee, as in the original. The event does not set `seendragon`, as the original did not.
- The `dragonattack` forest module works in a similar way.
- The chance shown in the module's event list is the registered 100; the chance used is set by the `collect-events`
  hook.

## Original
The unconverted module and its documentation: [`classic-lotgd/peerpressure.php`](../../classic-lotgd/peerpressure.php),
[`docs/modules/peerpressure.md`](../../docs/modules/peerpressure.md).
