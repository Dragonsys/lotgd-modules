# Race - Vulcan

`classic-lotgd/racevulcan.php` · **Category:** Races · **Version:** 1.0 · **Author:** Lewis Little
**Requires:** None (`cities` optional for the village)
**Source:** Races__racevulcan.zip from dragonprime-reborn.ca

## Summary
A copy of the core Human race module renamed to "Vulcan", with its own village (default "Vulcan") and stable. Vulcans get one extra forest fight per day, like core Humans. Much of the village text still describes the human city.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- Always offered on the race choice screen (no DK requirement). Home city is the Vulcan village; new characters start there and become its newest resident.
- **Every new day:** +1 forest fight.
- **Village** (`villagename`, default Vulcan) with `cities`: travel links ("Safer Travel" from the capital, "More Dangerous Travel" otherwise, superuser link), village text, sundial clock and calendar, own commentary section `village-Vulcan`, valid forest location.
- **Stable "Bertold's Bestiary"** is available in the village, with replaced stable texts; listed as a stable location.
- **Mine:** `minedeathchance`% (default 90) death chance.
- Character stats show Race. Registers "Vulcan" with `racenames`.
- Renaming the village moves players and home-city prefs (values escaped with `addslashes`). Uninstall moves residents to the capital and resets the race.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Vulcan village | Vulcan |
| minedeathchance | Chance for Vulcans to die in the mine | 90 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — race option and home city.
- `newday` — extra forest fight.
- `villagetext`, `stabletext`, `stablelocs`, `travel`, `validlocation`, `validforestloc`, `moderate`, `changesetting` — village and stable.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.
- `racenames` — registers the race.

## Database & files
No tables. Updates `accounts` (location, race) and `module_userprefs` (cities homecity).

## Notes
- Village title and text still say "City of Men" and "Bertold's Bestiary" is the same stable as the human city; running it next to `racehuman` gives two near-identical towns.
- `download` claims "core_module"; it is not part of core.
