# Circulum Vitae - Damage Shield Reward

`classic-lotgd/circulumdmgshld.php` · **Category:** Circulum Vitae · **Version:** 1.01 · **Author:** Kalisiin, based heavily on Circulum Vitae - Regen Buff by Iori
**Requires:** None (needs circulum to be useful, but does not declare it)
**Source:** circulumdamageshield.zip from dragonprime-reborn.ca

## Summary
A reward for the Circulum Vitae rebirth system that gives the player a permanent damage-shield buff, stronger with each pick.

## Resurrection compatibility
**Not planned for conversion.** The damage shield reward is another Circulum Vitae add-on, and the rebirth system as a whole stays unconverted.

## What it does
- In the Secret Cave reward list it offers "Damage Shield Blessing" (inactive once `stack` reaches `maxstack`, default 5).
- Choosing it adds 1 to `stack`.
- Every new day the player gets a permanent buff (`rounds` -1) named `name` with `damageshield` = `stack` × `dmgshld` (default 0.5 per pick), reflecting that fraction of damage taken back at the attacker. Whether it works in master fights and PvP is controlled by `train` and `pvp`.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Display name of the buff | (blank) |
| dmgshld | Damage shield factor added per pick | 0.5 |
| train | Allow buff in master fights | 1 |
| pvp | Allow buff in PvP | 0 |
| maxstack | How many times it can be stacked (1–50) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |

## Hooks
- `circulum-items`: adds the reward to the cave list.
- `circulum-chosen`: increments `stack`.
- `newday`: applies the buff.

## Database & files
None.

## Notes
- The settings note says the value is multiplied by the player's level, but the code does not do that; the shield is just `stack` × `dmgshld` (2.5 at the defaults, i.e. 250% of damage reflected).
- With the default blank `name` the buff has no visible name in the stats.
