# Race - Selkie

`classic-lotgd/raceselkie.php` · **Category:** Races · **Version:** 1.0 · **Author:** Sneakabout
**Requires:** `raceelf` must be installed (install refuses otherwise); uses `specialtymysticpower` prefs
**Source:** Races__raceselkie.zip from dragonprime-reborn.ca

## Summary
A rare water-fey race that only unlocks for experienced Elf or Human players skilled in Mystical Powers. Selkies are weaker fighters but gain charm and extra Mystical Powers skill. A bug in the new-day code changes every Selkie's marriage on each new day, so this module should not be enabled without fixing it.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Unlocking:** at each dragon kill (`header-dragon`), `naturepotential` is set if the player is an Elf or Human with Mystical Powers skill (`specialtymysticpower` pref `skill`) of 16 or more, or is already a Selkie; otherwise it is cleared.
- **Race choice:** shown only with `naturepotential` and at least `mindk` dragon kills (default 10). Home city is the `raceelf` village.
- **On choosing:** specialty is forced to Mystical Powers ("MA") and charm +2.
- **Combat buff "Selkie's Weakness"** (every new day, permanent, PvP and training): attack ×0.9 and enemies deal ×1.05 damage.
- **Every new day:** +1 charm (see Notes).
- **Training:** after beating a master, gains one Mystical Powers skill level (regardless of current specialty).
- **PvP:** when a Selkie is attacked, their attack is lowered by 2+floor(level/5).
- **Mine:** `minedeathchance`% (default 15) chance to die.
- Character stats show the Race line.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Selkies to die in the mine | 15 |
| mindk | DKs needed before the race is available | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| naturepotential | Is this person good enough to become a Selkie? | 0 |

## Hooks
- `chooserace`, `setrace` — gated race option; sets specialty and charm.
- `newday` — buff, daily charm, home city.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.
- `header-dragon` — decides `naturepotential` at dragon kill.
- `pvpadjust` — lowers defender attack.
- `training-victory` — extra Mystical Powers skill.

## Database & files
None. Uninstall resets `accounts.race`.

## Notes
- **Bug:** newday uses `if ($session['user']['marriedto']=1)` (assignment, not comparison). Every Selkie's `marriedto` is set to account 1 every new day, and the +1 charm always applies.
- Depends on `specialtymysticpower` for the unlock check; without it nobody but existing Selkies qualifies.
- Not registered with `racenames`.
