# Auto Level Up

`classic-lotgd/autolevel.php` · **Category:** Forest · **Version:** 1.0.2 · **Author:** Thanatos, modified by MarcTheSlayer
**Requires:** None
**Source:** autolevel_v1.0.2.zip from dragonprime-reborn.ca

## Summary
An opt-in player preference that levels the character up automatically after a winning fight once they have enough experience, instead of challenging their master at the training ground.

## What it does
Only for players who set the `user_autotrain` preference:
- The training ground link (`train.php`) is hidden in the village.
- After any battle victory, if the player is below `levellimit` (default 15) and their experience plus this fight's experience reaches the next level's requirement, they gain a level: +1 level, +10 max HP and full heal, +5 soul points, +1 attack, +1 defense, +1 specialty use. The `training-victory` hook is fired so other modules react as to a master win.
- Referral rewards are paid as in core training, and companions level up if the `companionslevelup` game setting is on.
- Only one level is gained per victory.

## Settings
| Setting | Description | Default |
|---|---|---|
| levellimit | Maximum level that can be gained | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_autotrain | Level up automatically? | No |

## Hooks
- `village`: blocks the training nav for auto-levelling players.
- `battle-victory`: performs the level-up.

## Database & files
Updates the referrer's `donation` in `accounts` when a referral reward is due.

## Notes
- The referral branch calls `systemmail()` without including `lib/systemmail.php`; it relies on core having loaded it already.
- Level-ups can happen after any victory that fires `battle-victory` (including module fights and PvP), not only forest fights.
- Auto-levelling players skip the master fight and its experience checks.
