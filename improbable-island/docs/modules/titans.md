# Titans

`improbable-island/modules/titans.php` · **Category:** Improbable · **Version:** 2010-02-24 · **Author:** Dan Hall
**Requires:** None declared (needs worldmapen, cityprefs, combatbars, onslaught)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Giant multiplayer monsters that spawn at the edge of the world map and walk towards an outpost. Many players can fight the same Titan at once; when it dies, Requisition is paid into the bank of everyone who damaged it. Needs worldmapen, the cityprefs table, the combatbars module for comrade health bars and the onslaught module's city `defences` pref.

## What it does
- **Spawning:** at most once per minute, on a world map page, rolls 1–1000; at or below `spawnchance` (default 1) a Titan spawns on a random map edge with `titanhp` hitpoints (default 1,000,000), attack and defence 6–15, level 20, and a random outpost from `cityprefs` as its target.
- **Movement:** each Titan moves one square towards its target every 2 hours (checked when someone views the map). When it arrives it sets the outpost's `defences` (onslaught) to 0.
- **On the map:** players within 5 squares see where it is and which outpost it is heading for. On its square they get **Battle the Titan!** and are told how many others are fighting it.
- **Fighting:** the Titan's health is shared; every round is saved to the `titans` table and others' hits appear as a battle log (last 50 entries). Comrades' health bars are shown. Fleeing removes the player from the fight. Losing counts as a normal defeat ("by a Titan") and the player's location is set back to their last outpost.
- **Death:** 100,000 Requisition is split by damage dealt (proportional to the Titan's starting HP) and added to `goldinbank`, plus 1,000 for the killing blow, with a mail to each fighter. If the Titan lived less than about 95% of `desiredlifetime` (6 hours), the next one gets 5% more HP and spawn chance +1; if it lived more than 105%, 5% less HP and spawn chance -1 (minimum 1). Dead Titans are removed at the next server new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| spawnchance | Chance out of 1000 that a Titan spawns (rolled once per minute) | 1 |
| lastroll | Timestamp of the last spawn roll | 0 |
| desiredlifetime | Desired lifetime of a Titan in seconds | 21600 |
| totaltitans | Total Titans killed (view only) | |
| totallifetime | Total time Titans have been alive (view only) | |
| titanhp | Titan's starting hitpoints | 1000000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| info | Player's Titans info array | array() |

`info` is not used.

## Hooks
- `newday-runonce` – deletes dead Titans.
- `worldnav` – shows nearby Titans, battle link, spawn roll.

## Database & files
- Creates table `titans` (id, creature, battlelog) with serialized arrays.
- `titans/dohook/` – hook files; `titans/run/` – `beginbattle`, `battle`, `battleover` and `beta` (an older test fight hard-coded to Titan id 1); `titans/lib/lib.php` – all logic.
- Reads the `cityprefs` table and worldmapen settings `<city>X`/`<city>Y` and `worldmapsizeX/Y`.

## Notes
- `titanhp` is only saved when the new value is above 1,000,000, so the HP can rise but never fall below the default.
- Serialized arrays containing player names are written into SQL without escaping; a name with a quote would break the query.
- `reset(array_keys(...))` and `end(array_keys(...))` pass non-variables by reference, which gives notices on PHP 7+.
- The run function includes `titans/run/<titanop>.php` from the URL; forced navigation limits this to offered links.
