# Race - Ferengi

`classic-lotgd/raceferengi.php` · **Category:** Races · **Version:** 1.0 · **Author:** Daniel Cannon
**Requires:** None (village needs `cities`)
**Source:** Races__raceferengi.zip from dragonprime-reborn.ca

## Summary
A Star Trek joke race that is a near-copy of the core Human race: one extra forest fight a day and its own village, Ferenginar, with Bertold's Bestiary as the stable. Several Human texts were left unchanged.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** always offered. The text and nav still say "the city of men" and **"Human"**, so players may not realize this is the Ferengi choice. With `cities`, home city becomes Ferenginar; new characters (age 0) are moved there.
- **New day:** +1 forest fight, noted in the turn breakdown. (The text about finding gems and gold has no code behind it.)
- **Mine:** `minedeathchance`% (90).
- **Village (with `cities`):** fortified-village text mentioning a "latinum donations well", sundial clock and calendar, chat section `village-Ferengi`; stables unblocked and named "Bertold's Bestiary"; travel navs, valid location/forest location, moderation, stable location.
- **Stable text:** core-style Bertold dialogue for buying, selling and feeding mounts.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Ferengi village | Ferenginar |
| minedeathchance | Chance for Ferengi to die in the mine | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — extra forest fight, fixes home city.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village.
- `stabletext`, `stablelocs` — Bertold's Bestiary.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall/rename update `accounts` and `cities` prefs (not escaped).

## Notes
- The race-choice nav label is "Human"; if `racehuman` is also active there are two "Human" entries.
