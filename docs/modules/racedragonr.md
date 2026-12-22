# Race - Donator only Dragon Rider

`classic-lotgd/racedragonr.php` · **Category:** Races · **Version:** 1.01 · **Author:** Rolland - based on Storm Giant by Chris Vorndran
**Requires:** raceelf 1.0
**Source:** Races__Race - Dragon Rider 1.01.zip from dragonprime-reborn.ca

## Summary
A donator race bought in the Hunter's Lodge. Dragon Riders fight with a fire-breathing dragon minion and a defense bonus, and live in the Elf village. It is a newer version of `racedrider`, so enable only one of them.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `racedragonr` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Buying (Lodge):** players who have not bought it see "Acquire Dragon Rider blood (N points)". With at least `cost` (100) unspent points, confirming spends them, sets `bought` and changes the race immediately.
- **Race choice:** once bought, offered at every race selection. Home city is the Elf village (capital if `raceelf` is inactive); new characters (age 0) are moved there.
- **Combat buff "Dragon Mount"** (each new day, permanent, PvP and training): a dragon minion hitting for 0 to 3+ceil(level/2) per round, and defense +2+floor(level/3).
- **When attacked in PvP:** the attacker faces a slashing minion (0 to 3+ceil(level/2)) and the defender gets +2+floor(level/3) defense; stripped after the fight. `adjuststats` shows the defense bonus.
- **Mine:** `minedeathchance`% (10), with a save message.
- **Lodge description:** lists the race and its cost.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 10 |
| cost | Cost of the race in Lodge points | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Has bought the race | 0 |

## Hooks
- `lodge` — purchase nav.
- `pointsdesc` — Lodge description.
- `chooserace`, `setrace` — offer to buyers, home city.
- `newday` — dragon minion and defense buff.
- `pvpadjust`, `adjuststats`, `battle-victory`, `battle-defeat` — PvP minion and defense.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall resets Dragon Riders to unknown race.

## Notes
- `op=yes` does not check points again and depends on the navigation from `op=start`, which does check. A check there would be hardening only.
- The purchase sets the race without running `setrace`; the home city is fixed on the next new day.
- Same race name ("Dragon Rider") as `racedrider`.
