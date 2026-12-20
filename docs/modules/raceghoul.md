# Race - Ghoul

`classic-lotgd/raceghoul.php` · **Category:** Races · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** racevamp (checked at install)
**Source:** Races__raceghoul.zip from dragonprime-reborn.ca

## Summary
An undead race living in the Vampire village that gets extra hitpoints each day based on its favor with Ramius. Same code as `racedrow` apart from the home village and texts.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Install:** refuses unless `racevamp` is installed.
- **Race choice:** offered with at least `mindk` dragon kills (default 5). With `cities`, home city and location become the Vampire village (capital if inactive).
- **New day:** +(favor ÷ `divide`) hitpoints (default favor/3), not rounded. (The setrace text says "extra defense", but there is no defense bonus.)
- **Mine:** `minedeathchance`% (25), with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Ghouls to die in the mine | 25 |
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
None. Uninstall resets Ghouls to unknown race.

## Notes
- `divide` set to 0 causes a division-by-zero error on every hook.
- The chooserace text hard-codes "Crowmina" rather than the Vampire village name.
- Uninstall reads a nonexistent `villagename` setting (harmless).
