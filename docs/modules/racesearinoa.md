# Race - Searinoa

`classic-lotgd/racesearinoa.php` · **Category:** Races · **Version:** 1.02 · **Author:** Chris Vorndran
**Requires:** racetroll 1.0
**Source:** Races__racesearinoa.zip from dragonprime-reborn.ca

## Summary
A water-wielding swamp race bought with donation points in the Hunter's Lodge. Searinoans get an attack bonus and a water-jet "minion" that hits enemies every round, and they defend with the same jet in PvP.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. `racesearinoa` is a new playable race, and Resurrection refuses to start a new day for anyone who has chosen it. The module sets `accounts.race` via `chooserace`/`setrace` to a race outside the bundled set, and `resurrection_newday_validate()` throws "Invalid bundled identity" at `lib/newday_daily.php:96-97` (Resurrection v1.1.0 source) unless the race is Human, Elf, Dwarf or Troll.

## What it does
- **Hunter's Lodge:** players with at least `cost` (default 500) unspent donation points who have not yet bought it see "Acquire Searinoan Blood". Confirming spends the points, sets `bought`, and immediately changes the player's race to Searinoa (the change is described as completing on the next new day).
- **Race choice screen:** the Searinoa option only appears for players who have bought it. Home city is the `racetroll` village (main village otherwise); new characters with `cities` start there.
- **Combat buff "Searinoan Water"** (every new day, permanent, also in PvP and training): one minion hit per round for 0 to 3+ceil(level/2) damage, plus attack increased by about 2+floor(level/3).
- **PvP defence:** when someone attacks a Searinoa, the attacker gets a buff that damages them for 0 to 3+ceil(level/2) per round, and the defender's attack is raised by 2+floor(level/3). The buff is stripped after the PvP fight ends.
- `adjuststats` (e.g. viewing a player's stats via other modules) also adds the attack bonus.
- **Mine:** `minedeathchance`% (default 60) chance to die, with its own save message.
- Appears on the donation points description page.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for a Searinoa to die in the mine | 60 |
| cost | Cost of race in Lodge points | 500 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Has the Searinoa race been bought | 0 |

## Hooks
- `chooserace`, `setrace` — race option (only if bought) and home city.
- `newday` — racial buff and home city check.
- `raceminedeath` — mine death chance.
- `pvpadjust`, `adjuststats` — PvP defence buff and attack bonus.
- `battle-victory`, `battle-defeat` — removes the PvP defender buff after PvP fights.
- `pointsdesc` — line on the points page.
- `lodge` — purchase link.
- `racenames` — registers "Searinoa".

## Database & files
None. Uninstall resets `accounts.race` for Searinoans.

## Notes
- The points-page text has no `%s`, so the cost is never shown there.
- The Lodge link has `op` twice (`op=lodge&op=start`); the second value wins, so it works.
- `bought` is never cleared (not even on uninstall or race change), so a player only ever pays once.
