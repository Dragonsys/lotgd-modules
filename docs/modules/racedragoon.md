# Race - Dragoon

`classic-lotgd/racedragoon.php` · **Category:** Races · **Version:** 1.2 · **Author:** DaFish
**Requires:** raceelf 1.0
**Source:** Races__racedragoon0.zip from dragonprime-reborn.ca

## Summary
A donator race bought in the Hunter's Lodge and usable after enough dragon kills. Dragoons get an attack bonus and more often avoid being ambushed, but their dragon blood burns them for a few HP each round.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Buying (Lodge):** players who have not bought it see "Acquire the secrets of Dragoon (N points)". With `cost` (1000) unspent points, confirming spends them and sets `bought`. If the player already has `mindk` (15) dragon kills the race changes immediately; otherwise it becomes available once they reach that many.
- **Race choice:** offered when bought and the player has at least `mindk` dragon kills. Home city: see Notes (normally the capital). New characters (age 0) are moved there.
- **Combat buff "Dragon Strike"** (each new day, permanent, training but not PvP): attack +2+floor(level/5), and a "minion" that damages the **player** for 0–5 HP each round.
- **Forest encounters:** 40% chance to set `didsurprise`, which skips battle.php's ambush/surprise roll.
- **PvP:** when attacked, +1+floor(level/5) attack; `adjuststats` shows +2+floor(level/5) attack.
- **Mine:** `minedeathchance`% (10), with a save message.
- **Lodge description:** lists the race and its cost.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 10 |
| cost | Cost of the race in Lodge points | 1000 |
| mindk | Dragon kills needed to use the race | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Has bought the race | 0 |

## Hooks
- `lodge` — purchase nav.
- `pointsdesc` — Lodge description.
- `chooserace`, `setrace` — offer to buyers with enough DKs, home city.
- `newday` — attack buff with self-damage.
- `creatureencounter` — surprise chance, gold (no change), fixes home city.
- `pvpadjust`, `adjuststats` — PvP attack bonus.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall resets Dragoons to unknown race.

## Notes
- The hook's city lookup checks `is_module_active("racedwarf")` but reads the Elf village name, so the home city set at race choice is the Elf village only if Dwarves are active, otherwise the capital; `checkcity` (Elf-based) then changes it on the next encounter or new day.
- `goldloss` is not a setting, so the gold "loss" multiplier is 1 (no change), contrary to the header comment.
- `op=yes` does not check points again and depends on the navigation from `op=start`. A check there would be hardening only.
- The self-damage minion can kill a low-HP player, as the header comment warns.
