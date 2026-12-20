# Race - Orc

`classic-lotgd/raceorc.php` · **Category:** Races · **Version:** 1.2 · **Author:** Thanatos, based on Chris Vorndran's raceorc
**Requires:** None
**Source:** Races__RacePack.zip from dragonprime-reborn.ca

## Summary
A configurable "levelling" Orc race from Thanatos's RacePack (same code as `raceharpy` and `raceminotaur`, without the gold bonus). Defaults: +10 forest fights and +50 hit points every day, attack ×2, enemy damage ×0.8, no mine deaths; the race gains levels from battle wins that raise attack, turns and HP.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** offered to both sexes with at least `dk_req` dragon kills (default 0), if the player's `race_on` pref is set (default yes). One-line text "The Orcs, a brutish race indeed..".
- **Setrace:** with `cities`, sets the home city to `startloc` and moves the player there.
- **New day:** the player gains `hpup` + race level×`levelhpinc` current hit points, `turnsup` + level×`levelturninc` forest fights and `pvpup` + level×`levelpvpinc` PvP fights, and gets a permanent buff `buffname` with attack mod `atkmod` (+ level×`levelatkinc`), defense mod `defmod`, enemy damage mod `badguydmgmod`, `dmgshield` and `lifetap` (PvP and training). Per-level increments only apply when the base value is above 1 (attack/defense/HP) or above 0 (lifetap/damage shield).
- **Race levels:** each battle victory and PvP win adds a point; at exactly `cre_req` points (default 170) the race level rises by one, up to `levels` (default 40). At max level, defaults give about +50 turns, +1050 HP per day and attack ×3.6.
- **Mine:** `minedeathchance`% (default 0).
- **Character stats:** "Race: Orc(Level N)".

## Settings
| Setting | Description | Default |
|---|---|---|
| turnsup | Extra turns per day | 10 |
| pvpup | Extra PvP fights per day | 0 |
| buffname | Buff name | `@Orcish Might`0 |
| hpup | Hit point bonus per day | 50 |
| atkmod | Attack multiplier | 2 |
| defmod | Defense multiplier | 1 |
| badguydmgmod | Enemy damage multiplier | .8 |
| lifetap | Lifetap | 0 |
| dmgshield | Damage shield | 0 |
| startloc | Starting village | capital village name |
| minedeathchance | Chance to die in the mine (0-100) | 0 |
| dk_req | Dragon kills needed before the race is available | 0 |
| racename | Race name (hidden) | Orc |
| levels | Max race levels (0 to disable) | 40 |
| levelatkinc | Attack buff increase per level | .04 |
| leveldefinc | Defense buff increase per level | 0 |
| levelturninc | Turn increase per level | 1 |
| levelpvpinc | PvP increase per level | 0 |
| levelhpinc | Hit point increase per level | 25 |
| levelltinc | Lifetap increase per level | 0 |
| leveldsinc | Damage shield increase per level | 0 |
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
- `battle-victory`, `pvpwin` — race level progress.
- `charstats` — race and race level.
- `raceminedeath` — mine death chance.
- `racenames` — registers "Orc".
- `creatureencounter` — registered but not handled.

## Database & files
No tables.

## Notes
- **PHP 8:** `chooserace` uses a bareword key (`$session[user][dragonkills]`), a fatal error on PHP 8 for every player reaching the race page.
- Uninstall resets `race='Orc '` (trailing space), so stored races are not reset.
- The race text's `<a>` tag is never closed.
- Same module name and race name as the core-style `raceorc` it is based on; they cannot be installed side by side.
- Level-up uses `==` against `cre_req`; lowering `cre_req` below a player's count stops that player levelling.
