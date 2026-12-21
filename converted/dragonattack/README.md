# The Dragon Attacks

`dragonattack.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Pushes players who linger at level 15 into fighting the Green Dragon. The module counts the new days a player spends
at level 15; once they have spent `daysfree` days there, the event fires in the forest: the Green Dragon swoops down,
carries them off to its cave, and the only way on is "Attack the Dragon", the game's normal dragon fight without its
cave intro.

## Installing on Resurrection
1. Unzip `dragonattack.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dragonattack.php` in `modules/` and this README in `docs/dragonattack/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dragonattack` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dragonattack'` to `resurrection_bundled_modules()` and
   `'dragonattack' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| daysfree | Days at level 15 before the dragon may attack | int | 2 |

| Preference | Description | Type | Default |
|---|---|---|---|
| dayspast | New days spent at level 15 (0 on any new day below it) | int | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dragonattack/dragonattack.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The forest and travel event chances were computed (`require_once(...); return dragonattack_victimtest();`), which
  Resurrection refuses at runtime. Both are now registered with the plain chance `"return 100;"`, and a new
  `collect-events` hook gives the event, on every draw, the chance `dragonattack_victimtest()` gives (100 for a
  level-15 player with at least `daysfree` days at level 15, else 0). It then shares the draw out among the events
  again exactly as the game's `module_collect_events()` does. An event the game has blocked stays at 0.
- **Starting the dragon fight on Resurrection.** The event links to the game's own route, `dragon.php?nointro=1`,
  as before. Resurrection's cave refuses to begin while an event is pending (`specialinc` must be empty), and the
  original kept `specialinc` set through the fight. The event now ends on its own page (`specialinc` cleared), so
  "Attack the Dragon" opens the cave's "Confront the Green Dragon" form, and the fight runs on the dragon route as
  any dragon fight (POST rounds, its own win and death).
- **No trap for the wrong player.** Before the dragon grabs anyone, the event checks again that the player is level
  15 or more, alive, with hitpoints above 0 and no fight stored, the same things the cave checks before it begins.
  Anyone else hears a far-off roar and the event ends with the forest's links. A player who has killed the dragon this
  dragon kill is back at level 1 (and the slain dragon's epilogue is stored as a fight), so they can neither be
  chosen nor carried off.
- The `battle-defeat` hook is kept as a safety net (it clears a pending `module:dragonattack` event after a lost
  dragon fight); it now checks that the battle options exist before reading their type.
- Settings and prefs are cast to integers (they are stored as text), and the module is named in every
  `get_module_pref()`/`set_module_pref()`.

## Limits on Resurrection
- The `travel` event is kept registered but never fires: travel events belong to the Cities module, which Resurrection
  does not have. Only the forest event works.
- As in the original, a carried-off player cannot get away: the event offers only "Attack the Dragon", and in the
  dragon's cave a Run never succeeds ("The creature's tail blocks the only exit") (the forest's own "Seek Out the Green Dragon" offers fleeing to the inn; this event does not). The event
  does not set `seendragon`, as the original did not.
- The `peerpressure` village module works in a similar way; this module does not need it.
- The event chance shown in the module's event list is the registered 100; the chance used is set by the
  `collect-events` hook.

## Original
The unconverted module and its documentation: [`classic-lotgd/dragonattack.php`](../../classic-lotgd/dragonattack.php),
[`docs/modules/dragonattack.md`](../../docs/modules/dragonattack.md).
