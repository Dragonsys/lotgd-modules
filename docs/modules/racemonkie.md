# Race - Monkie

`classic-lotgd/racemonkie.php` · **Category:** Races · **Version:** 1.11 · **Author:** Retext By Monkie... Original code Imp by Chris Vorndran
**Requires:** `raceelf` must be installed (install refuses otherwise)
**Source:** Races__racemonkie.zip from dragonprime-reborn.ca

## Summary
A joke re-text of `raceimp`: a male-only monkey race living in the Elf village, with an attack buff based on charm.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** offered to male characters with at least `mindk` dragon kills (default 5). Home city is the Elf village (`raceelf`) or the capital; the player is moved there.
- **New day:** permanent "Monkie poop throwing" buff, attack modifier `1 + (1 + monkie) / attack`, where `monkie = round(charm / divide)` capped at `max` (default 5) — up to +6 effective attack (PvP and training).
- **Mine:** `minedeathchance`% (default 25), with a custom escape message.
- **Character stats:** "Race: Monkie".
- Uninstall resets Monkies to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Chance for Monkie to die in the mine (0-100) | 25 |
| divide | Charm is divided by this value to give the buff | 5 |
| max | Cap for the charm buff calculation | 5 |
| mindk | Dragon kills needed before the race is available | 5 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — charm-based attack buff.
- `charstats`, `raceminedeath`.
- `racenames` — registers "Monkie".

## Database & files
No tables.

## Notes
- Same code as `raceimp`; the settings header still says "Imp Race Settings" and the download URL points to the Imp.
- `divide` of 0 causes a division by zero on every hook call.
- Uninstall reads a nonexistent `villagename` setting, so it moves nobody.
