# Race - Harpy

`classic-lotgd/raceharpy.php` · **Category:** Races · **Version:** 1.2 · **Author:** Thanatos
**Requires:** None
**Source:** Races__RacePack.zip from dragonprime-reborn.ca

## Summary
A female-only, fully configurable "levelling" race from Thanatos's RacePack (siblings: `raceminotaur`, `raceorc`). With default settings it is very strong: +10 forest fights and +70 hit points every day, attack ×1.9, defense ×1.5, enemy damage ×0.7, creature gold ×1.4, and no mine deaths. The race also gains levels from battle wins that raise these bonuses further.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. New day would fail for anyone who picked this race. `raceharpy` adds the race by setting `accounts.race` through `chooserace`/`setrace`, but Resurrection only accepts Human, Elf, Dwarf and Troll: `resurrection_newday_validate()` throws "Invalid bundled identity" for the rest (`lib/newday_daily.php:96-97`, Resurrection v1.1.0 source).

## What it does
- **Race choice:** offered to female characters with at least `dk_req` dragon kills (default 0), and only if the player's `race_on` pref is set (default yes). Text: "High on cliffs of <start village>, home to the lethal Harpy."
- **Setrace:** with `cities`, sets the home city to `startloc`; brand-new characters are moved there.
- **New day:** the player gains `hpup` + race level×`levelhpinc` current hit points, `turnsup` + level×`levelturninc` forest fights and `pvpup` + level×`levelpvpinc` PvP fights, then gets a permanent buff named `buffname` with attack mod `atkmod` (+ level×`levelatkinc`), defense mod `defmod` (+ level×`leveldefinc`), enemy damage mod `badguydmgmod`, `dmgshield` and `lifetap` (PvP and training). Per-level increments only apply when the base value is above 1 (attack/defense/HP) or above 0 (lifetap/damage shield).
- **Forest fights:** creature gold ×(`goldmod` + race level×`goldmodlvl`).
- **Race levels:** each battle victory and PvP win adds a point; at exactly `cre_req` points (default 190) the race level rises by one, up to `levels` (default 45). At max level, defaults give roughly +55 turns, +45 PvP fights and +1645 HP per day.
- **Mine:** `minedeathchance`% (default 0) chance to die.
- **Character stats:** "Race: Harpy(Level N)".

## Settings
| Setting | Description | Default |
|---|---|---|
| turnsup | Extra turns per day | 10 |
| pvpup | Extra PvP fights per day | 0 |
| buffname | Buff name | `@Eye of the Harpy`0 |
| hpup | Hit point bonus per day | 70 |
| atkmod | Attack multiplier | 1.9 |
| defmod | Defense multiplier | 1.5 |
| badguydmgmod | Enemy damage multiplier | .7 |
| goldmod | Creature gold multiplier | 1.4 |
| lifetap | Lifetap | 0 |
| dmgshield | Damage shield | 0 |
| startloc | Starting village | capital village name |
| minedeathchance | Chance to die in the mine (0-100) | 0 |
| dk_req | Dragon kills needed before the race is available | 0 |
| racename | Race name (hidden) | Harpy |
| levels | Max race levels (0 to disable) | 45 |
| levelatkinc | Attack buff increase per level | .03 |
| leveldefinc | Defense buff increase per level | .01 |
| levelturninc | Turn increase per level | 1 |
| levelpvpinc | PvP increase per level | 1 |
| levelhpinc | Hit point increase per level | 35 |
| levelltinc | Lifetap increase per level | 0 |
| leveldsinc | Damage shield increase per level | 3 |
| goldmodlvl | Gold mod increase per level | .01 |
| cre_req | Battle victories required to level up the race (0 to disable) | 190 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| level | Race level | 0 |
| cre | Battle victory points toward the next race level | 0 |
| race_on | Can the user become this race | 1 |

## Hooks
- `chooserace`, `setrace` — selection and home city.
- `newday` — daily HP/turn/PvP bonuses and buff.
- `creatureencounter` — gold multiplier, home-city check.
- `battle-victory`, `pvpwin` — race level progress.
- `charstats` — race and race level.
- `raceminedeath` — mine death chance.
- `racenames` — registers "Harpy".

## Database & files
No tables.

## Notes
- **PHP 8:** `chooserace` uses bareword keys (`$session[user][dragonkills]`, `$session[user][sex]`). These are undefined constants and a fatal error on PHP 8; the hook runs for every player who reaches the race selection page.
- Uninstall resets `race='Harpy '` (trailing space), so stored races are not actually reset.
- Level-up uses `==` against `cre_req`; lowering `cre_req` below a player's current count stops that player levelling for good.
- `leveldsinc` (default 3) does nothing while the base `dmgshield` is 0.
- `atkmod`/`defmod` are declared `int` although their defaults are fractions.
- Battle victories count from any fight type, not just the forest.
