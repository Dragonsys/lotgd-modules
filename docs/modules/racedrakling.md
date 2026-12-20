# Race - Drakling

`classic-lotgd/racedrakling.php` · **Category:** Races · **Version:** 1.1 · **Author:** Thanatos, based on Eric Stevens racehuman
**Requires:** None
**Source:** Races__racedrakling.zip from dragonprime-reborn.ca

## Summary
A "dragon-blooded" race built on the same configurable race-pack template as `racecyclops`: every bonus is a setting and the race levels up through forest and PvP wins. Defaults are very strong (double attack, +150 HP and +5 turns a day, lifetap and damage shield).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new playable race; a player who picks it cannot get a new day. Details: Sets accounts.race to a non-bundled race via chooserace/setrace; lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Race choice:** offered when the player's `race_on` pref is on (default yes) and they have at least `dk_req` dragon kills (default 2). Home city is `startloc` (default the capital); new characters (age 0) are moved there.
- **New day:** +`hpup` HP (150), +`turnsup` turns (5), +`pvpup` PvP fights (0), and a permanent buff `buffname` (PvP and training): attack ×`atkmod` (2), defense ×`defmod` (1.2), enemy damage ×`badguydmgmod` (1.2), `lifetap` 0.7 and `dmgshield` 0.7.
- **Race levels:** every `cre_req` (150) battle victories or every `pvp_req` (100) PvP wins raises the race level by one, up to `levels` (35). Each level adds per day: +`levelatkinc` attack mult (0.03), +`leveldefinc` defense mult (0.02), +`levelturninc` turn (1), +`levelpvpinc` PvP fight (1), +`levelhpinc` HP (10), plus lifetap/damage-shield increments (0). The stats panel shows "Race Level".
- **Mine:** `minedeathchance`% (0).

## Settings
| Setting | Description | Default |
|---|---|---|
| turnsup | Extra turns per day | 5 |
| pvpup | Extra PvP fights per day | 0 |
| buffname | Buff name | Dragonic Powers |
| hpup | Hitpoint bonus per day | 150 |
| atkmod | Attack multiplier | 2 |
| defmod | Defense multiplier | 1.2 |
| badguydmgmod | Enemy damage multiplier | 1.2 |
| lifetap | Lifetap | .7 |
| dmgshield | Damage shield | .7 |
| favor | Underworld favor (unused) | 25 |
| startloc | Starting village | capital (game `villagename`) |
| minedeathchance | Chance to die in the mine | 0 |
| dk_req | DKs needed before the race is available | 2 |
| racename | Race name (hidden) | drakling |
| levels | Maximum race levels (0 disables) | 35 |
| levelatkinc | Attack multiplier added per level | .03 |
| leveldefinc | Defense multiplier added per level | .02 |
| levelturninc | Turns added per level | 1 |
| levelpvpinc | PvP fights added per level | 1 |
| levelhpinc | HP added per level | 10 |
| levelltinc | Lifetap added per level | 0 |
| leveldsinc | Damage shield added per level | 0 |
| pvp_req | PvP wins per race level (0 disables) | 100 |
| cre_req | Battle victories per race level (0 disables) | 150 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| level | Race level | 0 |
| pvp | PvP points toward next level | 0 |
| cre | Victory points toward next level | 0 |
| race_on | Can user become this race | 1 |

## Hooks
- `chooserace`, `setrace` — offer and home city.
- `newday` — daily bonuses and race buff.
- `battle-victory`, `pvpwin` — race-level progress.
- `raceminedeath` — mine death chance.
- `charstats`, `racenames` — race and race level display.
- `creatureencounter` — registered, but there is no handler.

## Database & files
None.

## Notes
- The buff uses the key `dmgshield`, but the core buff key is `damageshield`, so the damage-shield settings have no effect.
- **PHP 8:** `$session[user][dragonkills]` (bare-word keys) is a fatal error on PHP 8.
- The `favor` setting is never used.
- Level-up checks use `==`, so lowering a requirement below a player's current count stops their progress.
- Uninstall matches `'Drakling '` (capital D, trailing space) against the stored `drakling`; it works only on case-insensitive, trailing-space-ignoring collations (the usual MySQL defaults).
