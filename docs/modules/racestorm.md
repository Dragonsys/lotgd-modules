# Race - Storm Giant

`classic-lotgd/racestorm.php` · **Category:** Races · **Version:** 1.01 · **Author:** Chris Vorndran
**Requires:** `racedwarf` 1.0

## Summary
A premium player race bought with donator points in the Hunter's Lodge. Storm Giants hit enemies with a boulder every round and get extra defence.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Purchase:** the Lodge shows "Acquire Storm Giant blood (N points)" (`cost`, default 100) until bought. With enough unspent points the player confirms; the points are spent, `bought` is set and the player's race is changed to Storm Giant at once. After that, Storm Giant appears on the race choice screen for that player (e.g. after a dragon kill).
- **Home city:** the `racedwarf` village (main village if `racedwarf` is inactive); new characters start there with `cities`.
- **Combat buff "Storm Giant's Boulder"** (each new day, permanent, also in PvP and training): a boulder hits the enemy for 0 to 3+ceil(level/2) damage every round, and defence is raised by about 2 + floor(level/3).
- **PvP:** when someone attacks a Storm Giant, the attacker receives an enemy boulder buff (0 to 3+ceil(level/2) damage to them per round) and the target gets +2+floor(level/3) defence. The boulder buff is removed after the PvP fight ends.
- **Mine:** `minedeathchance`% (default 10) chance to die in the mine, otherwise a race save message.
- Listed on the points description page. On uninstall Storm Giants are reset to "unknown" race.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for a Storm Giant to die in the mine | 10 |
| cost | Cost of race in Lodge points | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Has Storm Giant race been bought | 0 |

## Hooks
- `lodge` — purchase nav.
- `pointsdesc` — lists the cost.
- `chooserace`, `setrace` — race choice (only if bought) and home city.
- `newday` — applies the racial buff.
- `pvpadjust`, `adjuststats` — defence bonus and attacker boulder buff.
- `battle-victory`, `battle-defeat` — remove the attacker boulder buff after PvP.
- `raceminedeath` — mine death chance.
- `racenames` — registers "Storm Giant".

## Database & files
None.

## Notes
- The race changes immediately on purchase, but the racial buff and home city are only applied at the next new day.
- `bought` is never cleared, so the race stays available to the player for good, including after uninstall/reinstall.
