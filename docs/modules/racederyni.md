# Race - Deryni

`classic-lotgd/racederyni.php` · **Category:** Races · **Version:** 1.0 · **Author:** Jonathan Newton
**Requires:** None (village needs `cities`)
**Source:** Races__racederyni.zip from dragonprime-reborn.ca

## Summary
A Human-style race (one extra forest fight a day) with its own forest village, Cor Culdi, whose stables are rebranded as "Pandora's Ranch". Based on the core Human race.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** always offered. With `cities`, home city becomes Cor Culdi; new characters (age 0) are moved there.
- **New day:** +1 forest fight, noted in the turn breakdown.
- **Mine:** `minedeathchance`% (90).
- **Village (with `cities`):** dark-wood city text, sundial clock and calendar, chat section `village-Deryni`; stables nav named "Pandora's Ranch"; travel navs, valid location/forest location, moderation; registered as a stable location.
- **Stable text:** in Cor Culdi the stables are Pandora's Ranch with custom buy/sell/feed dialogue.
- **Extra nav:** in the village set by `ranchloc` (default the capital) a "Pandora's Ranch" link to `ranch.php` is added to the tavern section.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Deryni village | Cor Culdi |
| minedeathchance | Chance for Derynis to die in the mine | 90 |
| ranchloc | Where Pandora appears (extra nav) | capital (game `villagename`) |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — extra forest fight, fixes home city.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village.
- `stabletext`, `stablelocs` — Pandora's Ranch stable text.
- `village` — "Pandora's Ranch" nav in the `ranchloc` village.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall/rename update `accounts` and `cities` prefs.

## Notes
- The `village` nav links to `ranch.php`, which is not a core 1.1.x file and is not included; on most servers it leads to a missing page. The `ranchloc` setting only controls that link.
- Code meant to follow `ranchloc` when a village is renamed is pasted inside the `raceminedeath` case as a nested switch, so it never runs.
