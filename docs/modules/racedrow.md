# Race - Drow

`classic-lotgd/racedrow.php` · **Category:** Races · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** raceelf (checked at install)
**Source:** Races__racedrow.zip from dragonprime-reborn.ca

## Summary
A dark-elf race that lives in the Elf village and gets extra hitpoints each day based on its favor with Ramius. Unlocked after a few dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Install:** refuses unless `raceelf` is installed.
- **Race choice:** offered with at least `mindk` dragon kills (default 5). With `cities`, home city and location become the Elf village (capital if inactive).
- **New day:** +(favor ÷ `divide`) hitpoints (default favor/3), not rounded.
- **Mine:** `minedeathchance`% (80), with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Drow to die in the mine | 80 |
| divide | Favor is divided by this for extra HP per day | 3 |
| mindk | Dragon kills needed | 5 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — favor-based HP, fixes home city.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall resets Drow to unknown race.

## Notes
- Setting `divide` to 0 causes a division-by-zero error on every hook call.
- Uninstall reads a `villagename` setting the module does not have (harmless).
