# Race - Half-Elf

`classic-lotgd/racehalfelf.php` · **Category:** Races · **Version:** 1.11 · **Author:** Billie Kennedy
**Requires:** `raceelf` must be installed (install refuses otherwise)
**Source:** Races__racehalfelf.zip from dragonprime-reborn.ca

## Summary
A Half-Elf race living in the Elf village: one extra forest fight per day and a defense buff, but less gold.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 0). Home city is the Elf village (`raceelf`) or the capital; the player is moved there.
- **New day:** +1 forest fight and a permanent "Half-Elvish Awareness" buff with `0.8 + floor(level/5)` extra defense (PvP and training).
- **Forest fights:** creature gold reduced by `goldloss`% (default 15).
- **PvP:** a Half-Elf defender gets `+1 + floor(level/5)` defense.
- **Mine:** `minedeathchance`% (default 90) chance to die, with a custom escape message.
- **Character stats:** "Race: Half-Elf".
- Uninstall resets Half-Elves to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 90 |
| mindk | Dragon kills needed before the race is available | 0 |
| cost | Donation points needed before the race is available | 0 |
| goldloss | Percent less gold found | 15 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — extra turn and buff.
- `creatureencounter` — gold reduction.
- `pvpadjust` — defender defense bonus.
- `charstats`, `raceminedeath`.
- `battle-victory` — registered but not handled.

## Database & files
No tables.

## Notes
- The `cost` setting is ignored: `chooserace` compares an undefined `$cost` (0) against the player's points.
- No `racenames` hook.
