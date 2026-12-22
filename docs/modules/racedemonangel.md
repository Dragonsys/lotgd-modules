# Race - Demonic Angel

`classic-lotgd/racedemonangel.php` · **Category:** Races · **Version:** 1.1 · **Author:** Rolland - based on Storm Giant by Chris Vorndran
**Requires:** towndonate (by SaucyWench)
**Source:** Races__Race - Demonic Angel.zip from dragonprime-reborn.ca

## Summary
A donator-only race bought in the Hunter's Lodge. Demonic Angels get a damaging magic minion and a defense bonus, and live in the `towndonate` donator town.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Buying (Lodge):** players whose lifetime donation points are at least `requiredpoints` (1000) and who have not bought it see "Acquire Demon and Angel blood (N points)". Confirming costs `cost` (100) spendable points, sets `bought` and changes the player's race immediately.
- **Race choice:** once bought, the race is offered at every race selection (e.g. after a dragon kill). Home city is the `towndonate` village (capital if inactive); new characters (age 0) are moved there.
- **Combat buff "Twilight Powers"** (each new day, permanent, PvP and training): a minion spell hitting for 0 to 3+ceil(level/2) each round, and defense +2+floor(level/3).
- **When attacked in PvP:** the attacker faces a magic minion (0 to 3+ceil(level/2) damage per round) and the defender gets +2+floor(level/3) defense; the temporary buff is stripped after the fight. `adjuststats` shows the defense bonus.
- **Mine:** `minedeathchance`% (10), with a save message.
- **Lodge description:** always lists the race and its point requirement.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance to die in the mine | 10 |
| requiredpoints | Lifetime donator points needed to buy (not used up) | 1000 |
| cost | Lodge points spent to buy | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | Has bought the race | 0 |

## Hooks
- `lodge` — purchase nav.
- `pointsdesc` — Lodge description.
- `chooserace`, `setrace` — offer to buyers, home city.
- `newday` — minion/defense buff, fixes home city.
- `pvpadjust`, `adjuststats`, `battle-victory`, `battle-defeat` — PvP minion and defense.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display.

## Database & files
None. Uninstall resets Demonic Angels to unknown race (the `bought` pref is removed with the module).

## Notes
- `op=yes` does not check points again and depends on the navigation from `op=start`, which does check. A check there would be hardening only.
- The purchase sets the race directly without running `setrace`, so the home city is fixed on the next new day.
- Race name contains a space ("Demonic Angel") and is put unencoded in the `setrace` URL.
