# Forest Preferences

`classic-lotgd/forestprefs.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Thanatos
**Requires:** None
**Source:** forestprefs.zip from dragonprime-reborn.ca

## Summary
Server-wide tuning of forest creatures and turns: multipliers for creature gold, experience, HP, attack and defense, creature bonuses scaled to the player's own stats, extra daily turns, weaker creatures for players with no dragon kills, and an optional "auto-train" that levels players up without fighting their master.

## What it does
- **Every creature encounter** (`creatureencounter`):
  - With "Farmy Protection" (`prot`) on and 0 DKs: creature HP x 0.5, attack and defense x 0.7; the multipliers below are not applied.
  - Otherwise: gold x `goldmult`, experience x `expmult`, HP x `creaturehp`, attack x `creatureatk`, defense x `creaturedef`, then + `hpmod` x player max HP, + `atkmod` x player attack, + `defmod` x player defense.
- **New day**: adds `addturns` forest fights.
- **AutoTrain** (`autotrain`): removes the train.php link from the village; after each won battle, if experience plus the creature's experience reaches the next level's requirement and the level is below `levellimit`, the player gains a level, +10 max HP, +5 soul points, +1 attack, +1 defense and +1 specialty level, and the `training-victory` hook runs.

## Settings
| Setting | Description | Default |
|---|---|---|
| expmult | Multiply experience by | 1 |
| goldmult | Multiply gold by | 1 |
| creaturehp | Creature hitpoints multiplier | 1 |
| creatureatk | Creature attack multiplier | 1 |
| creaturedef | Creature defense multiplier | 1 |
| hpmod | HP bonus (x player max HP) | 0 |
| atkmod | Attack bonus (x player attack) | 0 |
| defmod | Defense bonus (x player defense) | 0 |
| addturns | Additional turns per day | 0 |
| prot | "Farmy" protection for 0-DK players enabled | 1 |
| autotrain | AutoTrain enabled | 0 |
| levellimit | Maximum level that can be gained | 15 |

## Player preferences
None (a flawless-fights pref is commented out).

## Hooks
- `village`: blocks `train.php` when AutoTrain is on.
- `newday`: extra turns.
- `creatureencounter`: creature stat changes.
- `battle-victory`: AutoTrain level-up.

## Database & files
None.

## Notes
- Protection is on by default, so installing the module immediately makes creatures much weaker for all 0-DK players.
- AutoTrain does not check the battle type, so any battle victory that fires `battle-victory` can level the player. It skips the core training flow (master fight, `training` hooks other than `training-victory`, news), and since train.php is blocked players cannot reach the master at all.
