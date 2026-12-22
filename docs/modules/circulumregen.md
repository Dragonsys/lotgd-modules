# Circulum Vitae - Regen Buff Reward

`classic-lotgd/circulumregen.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Iori, based on Circulum Vitae - Additional Turns by Oliver Brendel
**Requires:** None (needs circulum to be useful, but does not declare it)
**Source:** cv_modulepack2.zip from dragonprime-reborn.ca

## Summary
A reward for the Circulum Vitae rebirth system that gives the player a permanent in-combat regeneration buff, stronger with each pick and with level.

## Resurrection compatibility
**Not planned for conversion.** This regeneration reward belongs to Circulum Vitae, which I'm not converting along with its add-ons.

## What it does
- In the Secret Cave reward list it offers "Restoration Blessing" (inactive once `stack` reaches `maxstack`, default 5).
- Choosing it adds 1 to `stack`.
- Every new day the player gets a permanent buff named `name` that heals round(`stack` × `regen` × level) hitpoints each combat round (default 0.5 per pick). Master fight and PvP use are controlled by `train` and `pvp`.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Display name of the buff | (blank) |
| regen | Regen factor per pick (multiplied by level) | 0.5 |
| train | Allow buff in master fights | 1 |
| pvp | Allow buff in PvP | 0 |
| maxstack | How many times it can be stacked (1–50) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stack | Number of CVs the player has chosen this benefit | 0 |
| regenval | Hidden copy of the `regen` setting, used inside the buff formula | 0 |

## Hooks
- `circulum-items`: adds the reward to the cave list.
- `circulum-chosen`: increments `stack`.
- `newday`: copies the setting into `regenval` and applies the buff.

## Database & files
None.

## Notes
- The prefs title reads "Circulum Vitae Attack - User prefs" (copy-paste leftover).
