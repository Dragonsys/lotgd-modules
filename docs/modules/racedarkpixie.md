# Race - Dark Pixie

`classic-lotgd/racedarkpixie.php` · **Category:** Races · **Version:** 1.0 · **Author:** Justin (Diego) Holland - Built with Module Builder by Lonny Luberts
**Requires:** racedraconis (checked at install)
**Source:** Races__racedarkpixie.zip from dragonprime-reborn.ca

## Summary
A small attack-bonus race that lives in the Draconis village. Dark Pixies find occasional gems in the forest but get less gold.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Install:** refuses unless `racedraconis` is installed.
- **Race choice:** offered with at least `mindk` dragon kills (default 0). The intro text is an unfinished fragment ("In the city of Cecrops, your race of Dark Pixies, "). Home city is the `racedraconis` village (capital if inactive); new characters (age 0) are moved there.
- **Combat buff "Black Magic"** (each new day, permanent, PvP and training): attack +2+floor(level/5), but enemies deal 5% more damage.
- **Forest:** `goldgemchance`% (5) to find a gem after a forest win below level 15; creature gold reduced by `goldloss`% (15).
- **PvP:** when attacked, +2+floor(level/5) defense; `adjuststats` shows +2+floor(level/5) attack instead.
- **Mine:** `minedeathchance`% (40), with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 40 |
| goldgemchance | Percent chance to find a gem on forest victory | 5 |
| goldgemmessage | Gem message | Your Dark Pixie senses tingle, and you notice a gem! |
| goldloss | Percent less gold from creatures | 15 |
| mindk | Dragon kills needed | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — attack buff, fixes home city.
- `battle-victory` — gem chance.
- `creatureencounter` — gold reduction, fixes home city.
- `pvpadjust`, `adjuststats` — PvP stat changes.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall resets Dark Pixies to unknown race.

## Notes
- The race name contains a space ("Dark Pixie") and is placed unencoded in the `setrace` URL.
- The chooserace text hard-codes "Cecrops" instead of using the Draconis village name.
- The gem find is not written to the debug log (line commented out).
