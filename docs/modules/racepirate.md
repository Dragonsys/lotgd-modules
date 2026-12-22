# Race - Pirate

`classic-lotgd/racepirate.php` · **Category:** Races · **Version:** 1.0 · **Author:** John McNally, based on troll race by Eric Stevens
**Requires:** None (the village needs `cities`)
**Source:** piratepack.zip from dragonprime-reborn.ca

## Summary
A Pirate race (a reskin of the core Troll race) with a level-scaling attack bonus and its own port village, Port Royal.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** always offered. Sets the `cities` home city; brand-new characters are moved there.
- **New day:** permanent "Street Smarts" buff, `+1 + floor(level/5)` attack (PvP and training).
- **Stats / PvP:** the same attack bonus is added via `adjuststats` and to a Pirate defender in PvP.
- **Mine:** `minedeathchance`% (default 90).
- **Character stats:** "Race: pirate".
- **Village (with `cities`):** docks text, sun clock, wind-and-sea calendar, "be sayin'" say line, navs renamed "Seek Other Lands", "Brawls", "Booty N' Baubles", "The Docks", "Info"; chat section `village-pirate`; standard travel links.
- Uninstall moves residents to the capital and resets Pirates to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Pirate village | Port Royal |
| minedeathchance | Chance for Pirates to die in the mine (0-100) | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — attack buff.
- `adjuststats`, `pvpadjust` — level-based attack.
- `charstats`, `raceminedeath`, `racenames`.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — the village.

## Database & files
No tables.

## Notes
- The race is stored in lowercase ("pirate"), unlike other races; uninstall matches 'Pirate', which works only because MySQL comparisons are usually case-insensitive.
- `download` claims `core_module`, which it is not.
- The default village name contains a space and is used unencoded in travel URLs; uninstall SQL is unescaped.
