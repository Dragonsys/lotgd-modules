# Race - canadian

`classic-lotgd/racecanadian.php` · **Category:** Races · **Version:** 1.0 · **Author:** Soj Services
**Requires:** None (village needs `cities`)
**Source:** canadian.zip from dragonprime-reborn.ca

## Summary
A joke race (Canadians "jazzed on Timmy's") that copies the core Human race: extra forest fights each day, plus a village (Ottawa) with its own rebranded stable, "Petland".

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** always offered. With `cities`, home city becomes Ottawa; new characters (age 0) are moved there.
- **New day:** +`bonus` forest fights (default 2), noted in the new-day turn breakdown.
- **Mine:** `minedeathchance`% (default 99) death chance.
- **Village (with `cities`):** "City of Ice" text, ice-sculpture clock and calendar, "gripe" chat intro, gate nav "Sled Dog tours", chat section `village-canadian`; travel navs (city name URL-encoded), valid location/forest location, moderation. The stables nav is unblocked in the village and registered as a stable location.
- **Stable text:** when in Ottawa, the stables become "Petland" run by Bob, with Canadian-themed dialogue for buying, selling and feeding mounts.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Canadian village | Ottawa |
| minedeathchance | Chance for Canadians to die in the mine | 99 |
| bonus | Extra forest fights per day (1–3) | 2 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — extra forest fights, fixes home city.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village.
- `stabletext`, `stablelocs` — Petland stable text and stable location.
- `racenames` — registers "canadian".

## Database & files
None. Uninstall/rename update `accounts` and `cities` prefs (rename escapes names, uninstall does not).

## Notes
- **PHP 8:** `$bonus==1?$one:$bonus==2?$two:$three` (unparenthesized nested ternary) is a fatal parse error on PHP 8 and deprecated on 7.4. The same line is in core-style race modules such as `racehuman`. On older PHP it evaluates left-to-right, so a bonus of 1 is shown as "two".
- The race is stored in lowercase ("canadian").
- Does not register `charstats`, so the race name is not added to the stats panel by this module.
