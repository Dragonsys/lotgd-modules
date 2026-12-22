# Race - Imp

`classic-lotgd/raceimp.php` · **Category:** Races · **Version:** 1.11 · **Author:** Chris Vorndran
**Requires:** `raceelf` must be installed (install refuses otherwise)
**Source:** Races__raceimp.zip from dragonprime-reborn.ca

## Summary
A male-only Imp race living in the Elf village, with an attack buff based on the player's charm.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. A player who chose this new race would be unable to get a new day. Its `chooserace`/`setrace` handling stores a race that is not bundled, and `resurrection_newday_validate()` (lines 96-97 of `lib/newday_daily.php` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for everything except Human, Elf, Dwarf and Troll.

## What it does
- **Race choice:** offered to male characters with at least `mindk` dragon kills (default 5). Home city is the Elf village (`raceelf`) or the capital; the player is moved there.
- **New day:** permanent "Imp Trickery" buff, attack modifier `1 + (1 + imp) / attack`, where `imp = round(charm / divide)` capped at `max` (default 5). So up to +6 effective attack points (PvP and training).
- **Mine:** `minedeathchance`% (default 25), with a custom escape message.
- **Character stats:** "Race: Imp".
- Uninstall resets Imps to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Imp to die in the mine (0-100) | 25 |
| divide | Charm is divided by this value to give the buff | 5 |
| max | Cap for the charm buff calculation | 5 |
| mindk | Dragon kills needed before the race is available | 5 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — charm-based attack buff.
- `charstats`, `raceminedeath`.
- `racenames` — registers "Imp".

## Database & files
No tables.

## Notes
- `divide` of 0 causes a division by zero on every hook call (the value is computed before the switch).
- Uninstall reads a nonexistent `villagename` setting, so its location UPDATE moves nobody.
