# Race - Dark Elf

`classic-lotgd/racedarkelf.php` · **Category:** Races · **Version:** 1.3 · **Author:** Kevin Hatfield
**Requires:** None (village needs `cities`)
**Source:** Races__racedarkelf.zip from dragonprime-reborn.ca

## Summary
A Dark Elf race with a very small defense bonus and its own gloomy village, Kemsley. Based on the core Elf race code.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** offered with at least `mindk` dragon kills (default 0). With `cities`, home city and location become Kemsley.
- **Combat buff "Elven Perception"** (each new day, permanent, PvP and training): defense +0.7 (flat, not level-scaled).
- **PvP:** when attacked, the Dark Elf gets +1 attack.
- **Mine:** `minedeathchance`% (90).
- **Village (with `cities`):** foggy plagued-village text, "muses" sayline, navs "Village Gates", "Training", "Market", "The Dark Tavern", chat section `village-DarkElf`; travel navs, valid location, moderation.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Dark Elf village | Kemsley |
| minedeathchance | Chance for Dark Elves to die in the mine | 90 |
| mindk | Dragon kills needed before the race is available | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — defense buff, fixes home city.
- `pvpadjust` — +1 attack when attacked.
- `raceminedeath` — mine death chance.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — village.
- `charstats` — shows the race ("DarkElf").

## Database & files
None. Install runs two UPDATE queries that set values to themselves (no effect). Rename updates `accounts` and `cities` prefs without escaping.

## Notes
- Uninstall does not declare `global $session` (so the current admin's race is not reset) and does not move players out of the village.
- Not registered for `racenames` or `validforestloc`.
- The buff has no `schema`.
