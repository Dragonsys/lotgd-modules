# Race - Cyclops

`classic-lotgd/racecyclops.php` · **Category:** Races · **Version:** 1.2 · **Author:** Thanatos
**Requires:** None
**Source:** Races__RacePack.zip from dragonprime-reborn.ca

## Summary
A fully configurable "giant" race from a generic race-pack template: every stat bonus is a setting, and the race itself levels up as the player wins fights. The default values are very strong (double attack, +100 HP a day); review the settings before enabling.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** offered when the player's `race_on` pref is on (default yes) and they have at least `dk_req` dragon kills (default 0). Home city is the `startloc` village (defaults to the capital); new characters (age 0) are moved there.
- **New day:** gains `hpup` hitpoints (100), `turnsup` forest fights (0), `pvpup` PvP fights (0), and a permanent buff (`buffname`, PvP and training) with attack ×`atkmod` (2), defense ×`defmod` (1.2), enemy damage ×`badguydmgmod` (0.8), plus `lifetap` and `dmgshield` (0).
- **Forest gold:** creature gold × (`goldmod` + race level × `goldmodlvl`), default ×1.4.
- **Race levels:** each forest victory or PvP win adds a point; every `cre_req` points (130) raises the race level by 1, up to `levels` (50). Each level adds to the daily bonuses: +`levelatkinc` attack mult (0.03), +`leveldefinc` defense mult (0.01), +`levelturninc` turn (1), +`levelpvpinc` PvP fight (1), +`levelhpinc` HP (40), plus lifetap/damage-shield increments (0). The attack/defense/HP increments only apply if the base value is above 1. The stats panel shows "Cyclops(Level N)".
- **Mine:** `minedeathchance`% (0) death chance.

## Settings
| Setting | Description | Default |
|---|---|---|
| turnsup | Extra turns per day | 0 |
| pvpup | Extra PvP fights per day | 0 |
| buffname | Buff name | Cyclopsish Might |
| hpup | Hitpoint bonus per day | 100 |
| atkmod | Attack multiplier | 2 |
| defmod | Defense multiplier | 1.2 |
| badguydmgmod | Enemy damage multiplier | .8 |
| goldmod | Gold multiplier | 1.4 |
| lifetap | Lifetap | 0 |
| dmgshield | Damage shield | 0 |
| startloc | Starting village | capital (game `villagename`) |
| minedeathchance | Chance to die in the mine | 0 |
| dk_req | DKs needed before the race is available | 0 |
| racename | Race name (hidden) | Cyclops |
| levels | Maximum race levels (0 disables) | 50 |
| levelatkinc | Attack multiplier added per level | .03 |
| leveldefinc | Defense multiplier added per level | .01 |
| levelturninc | Turns added per level | 1 |
| levelpvpinc | PvP fights added per level | 1 |
| levelhpinc | HP added per level | 40 |
| levelltinc | Lifetap added per level | 0 |
| leveldsinc | Damage shield added per level | 0 |
| goldmodlvl | Gold multiplier added per level | .01 |
| cre_req | Victories to gain a race level (0 disables) | 130 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| level | Race level | 0 |
| cre | Victory points toward the next level | 0 |
| race_on | Can user become this race | 1 |

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — daily HP/turn/PvP bonuses and race buff.
- `creatureencounter` — gold multiplier, fixes home city.
- `battle-victory`, `pvpwin` — race-level progress.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race display with level.

## Database & files
None.

## Notes
- The buff uses the key `dmgshield`, but the core buff key is `damageshield`, so the damage-shield settings have no effect.
- **PHP 8:** `$session[user][dragonkills]` uses bare words as array keys, which is a fatal error on PHP 8 (warning on 7.x).
- Uninstall matches `race='Cyclops '` (trailing space). Most MySQL collations ignore trailing spaces so it still works, but on NO PAD collations (MySQL 8 `utf8mb4_0900_*`) Cyclops players keep the race.
- `battle-victory` fires for every battle type, not just the forest. The level-up check uses `==`, so lowering `cre_req` below a player's current points stops their progress.
- At full race level the defaults give about +2,100 HP, +50 turns and +50 PvP fights per day, which is badly unbalanced.
- No village of its own; no `_run` function.
