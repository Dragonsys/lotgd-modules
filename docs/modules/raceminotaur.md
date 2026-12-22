# Race - Minotaur

`classic-lotgd/raceminotaur.php` · **Category:** Races · **Version:** 1.2 · **Author:** Thanatos
**Requires:** None
**Source:** Races__RacePack.zip from dragonprime-reborn.ca

## Summary
A male-only, fully configurable "levelling" race from Thanatos's RacePack (same code as `raceharpy` and `raceorc`). Defaults: +5 forest fights, +2 PvP fights and +100 hit points every day, attack ×1.8, defense ×1.3, enemy damage ×0.9, no mine deaths. The race gains levels from battle wins, and the per-level gold bonus grows very large.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Race choice:** offered to male characters with at least `dk_req` dragon kills (default 4), if the player's `race_on` pref is set (default yes). Text: "Deep in the Underground Labyrinth of <start village>, home to the fierce Minotaur".
- **Setrace:** with `cities`, sets the home city to `startloc`; brand-new characters are moved there.
- **New day:** the player gains `hpup` + race level×`levelhpinc` current hit points, `turnsup` + level×`levelturninc` forest fights and `pvpup` + level×`levelpvpinc` PvP fights, and gets a permanent buff `buffname` with attack mod `atkmod` (+ level×`levelatkinc`), defense mod `defmod` (+ level×`leveldefinc`), enemy damage mod `badguydmgmod`, `dmgshield` and `lifetap` (PvP and training). Per-level increments only apply when the base value is above 1 (attack/defense/HP) or above 0 (lifetap/damage shield).
- **Forest fights:** creature gold ×(`goldmod` + race level×`goldmodlvl`); with defaults that is ×1 at level 0 and ×6 at level 50.
- **Race levels:** each battle victory and PvP win adds a point; at exactly `cre_req` points (default 170) the race level rises by one, up to `levels` (default 50). At max level, defaults give about +55 turns, +52 PvP fights and +1850 HP per day.
- **Mine:** `minedeathchance`% (default 0).
- **Character stats:** "Race: Minotaur(Level N)".

## Settings
| Setting | Description | Default |
|---|---|---|
| turnsup | Extra turns per day | 5 |
| pvpup | Extra PvP fights per day | 2 |
| buffname | Buff name | `7Minotaur Might`0 |
| hpup | Hit point bonus per day | 100 |
| atkmod | Attack multiplier | 1.8 |
| defmod | Defense multiplier | 1.3 |
| badguydmgmod | Enemy damage multiplier | .9 |
| goldmod | Creature gold multiplier | 1 |
| lifetap | Lifetap | 0 |
| dmgshield | Damage shield | 0 |
| startloc | Starting village | capital village name |
| minedeathchance | Chance to die in the mine (0-100) | 0 |
| dk_req | Dragon kills needed before the race is available | 4 |
| racename | Race name (hidden) | Minotaur |
| levels | Max race levels (0 to disable) | 50 |
| levelatkinc | Attack buff increase per level | .03 |
| leveldefinc | Defense buff increase per level | .02 |
| levelturninc | Turn increase per level | 1 |
| levelpvpinc | PvP increase per level | 1 |
| levelhpinc | Hit point increase per level | 35 |
| levelltinc | Lifetap increase per level | 0 |
| leveldsinc | Damage shield increase per level | 0 |
| goldmodlvl | Gold mod increase per level | .1 |
| cre_req | Battle victories required to level up the race (0 to disable) | 170 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| level | Race level | 0 |
| cre | Battle victory points toward the next race level | 0 |
| race_on | Can the user become this race | 1 |

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — daily bonuses and buff.
- `creatureencounter` — gold multiplier, home-city check.
- `battle-victory`, `pvpwin` — race level progress.
- `charstats` — race and race level.
- `raceminedeath` — mine death chance.
- `racenames` — registers "Minotaur".

## Database & files
No tables.

## Notes
- **PHP 8:** `chooserace` uses bareword keys (`$session[user][dragonkills]`, `$session[user][sex]`), a fatal error on PHP 8 for every player reaching the race page.
- Uninstall resets `race='Minotaur '` (trailing space), so stored races are not reset.
- Level-up uses `==` against `cre_req`; lowering `cre_req` below a player's current count stops that player levelling.
- `atkmod`/`defmod` are declared `int` although their defaults are fractions.
