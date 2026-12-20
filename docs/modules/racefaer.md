# Race - Faerie

`classic-lotgd/racefaer.php` · **Category:** Races · **Version:** 1.11 · **Author:** Chris Vorndran
**Requires:** raceelf (checked at install)
**Source:** Races__racefaer.zip from dragonprime-reborn.ca

## Summary
A female-only race living in the Elf village, with a defense bonus that grows with the player's charm (capped). Unlocked after a few dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Install:** refuses unless `raceelf` is installed.
- **Race choice:** offered to female characters with at least `mindk` dragon kills (default 5). With `cities`, home city and location become the Elf village (capital if inactive).
- **Combat buff "Faerie Talisman"** (each new day, permanent, PvP and training): defense +1+min(round(charm ÷ `divide`), `max`) — with defaults, +1 to +6. The value is fixed at new-day time.
- **Mine:** `minedeathchance`% (25), with a save message.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Faerie to die in the mine | 25 |
| divide | Charm is divided by this value for the buff | 5 |
| max | Cap on the charm part of the buff | 5 |
| mindk | Dragon kills needed | 5 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — female-only offer and home city.
- `newday` — charm-based defense buff, fixes home city.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall resets Faeries to unknown race.

## Notes
- `divide` set to 0 causes a division-by-zero error on every hook.
- Uninstall reads a nonexistent `villagename` setting (harmless).
