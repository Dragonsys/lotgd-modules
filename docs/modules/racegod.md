# Race - God

`classic-lotgd/racegod.php` · **Category:** Races · **Version:** 1.1 · **Author:** Kyle Spence based off on Chris Vorndran imp
**Requires:** `raceelf` must be installed (install refuses otherwise)
**Source:** godandgoddess race.zip from dragonprime-reborn.ca

## Summary
A male-only, high-DK "God" race with a flat +30% attack buff. A sister module, `racegoddess`, is meant to be the female version. It is a minimal module with no village of its own.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racegod` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered only to male characters with at least `mindk` dragon kills (default 100).
- **Setrace:** sets the `cities` home city to the Elf village (from `raceelf`, or the capital if `raceelf` is inactive) and moves the player there; new characters become that city's "newest" resident.
- **New day:** permanent "God wishes" buff, attack ×1.3 (works in PvP and training).
- **Mine:** `minedeathchance`% (default 25) chance to die, with a custom escape message.
- **Character stats:** "Race: God" under Vital Info.
- Uninstall resets Gods to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for God to die in the mine (0-100) | 25 |
| divide | Attack is divided by this value to give buff | 2 |
| mindk | Dragon kills needed before the race is available | 100 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — home-city check and attack buff.
- `charstats` — race line.
- `raceminedeath` — mine death chance.
- `racenames` — registers "God".

## Database & files
No tables. Uninstall updates `accounts`.

## Notes
- `divide` is never used; the buff is hard-coded at 1.3.
- The daily `racegod_checkcity()` uses the capital as home city (or this module's nonexistent `villagename` setting if a module named `Arcadia` is active), so it overrides the Elf home city set at race selection.
- Uninstall moves players from this module's `villagename`, a setting that does not exist, so it moves nobody.
- The buff has no `schema`, so its name is not translated.
