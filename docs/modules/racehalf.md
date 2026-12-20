# Race - Halfling

`classic-lotgd/racehalf.php` · **Category:** Races · **Version:** 1.0 · **Author:** Jonathan Newton
**Requires:** None (the village needs `cities`)
**Source:** Races__racehalf.zip from dragonprime-reborn.ca

## Summary
A simple Halfling race with +20% creature gold and its own western village, "Overthere". It uses the same race name "Halfling" as `racehalfling`, so do not run both.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** always offered. Sets the `cities` home city to the Halfling village; brand-new characters start there.
- **Forest fights:** creature gold ×1.2 (fixed).
- No combat buff.
- **Mine:** `minedeathchance`% (default 90) chance to die.
- **Character stats:** "Race: Halfling".
- **Village (with `cities`):** western village text, tower clock, paper-boy calendar, "gossips" say line, navs renamed "UnderBridge", "Battles", "Market", "The Hovel"; chat section `village-Halfling`.
- **Travel:** standard safer/more dangerous travel and superuser links.
- Uninstall moves residents to the capital and resets Halflings to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Halfling village | Overthere |
| minedeathchance | Chance for Halflings to die in the mine (0-100) | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `creatureencounter` — gold bonus, home-city check.
- `charstats` — race line.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate` — the village.
- `changesetting` — meant to follow a village rename (broken, see Notes).
- `village` — registered but not handled.
- `racenames` — registers "Halfling".

## Database & files
No tables. Uninstall updates `accounts`.

## Notes
- Race name "Halfling" collides with `racehalfling` (same name, different bonuses and home city).
- `changesetting` checks for module `racehalfling` instead of `racehalf`, so renaming the village does not move players or home cities.
- The info array has `download` twice; the second (`core_module`) wins, although this is not a core module.
- Travel URLs use the village name unencoded; uninstall SQL is unescaped.
