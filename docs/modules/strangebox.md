# Strange Box

`classic-lotgd/strangebox.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Jeffrey Riddle (built with Module Builder by Lonny Luberts)
**Requires:** None
**Source:** strangebox.zip from dragonprime-reborn.ca

## Summary
A once-a-day forest event: the player finds a box with a button and may push it to gain or lose a stat.

## What it does
- Forest special, chance 100 until the player has seen it that day.
- **Continue on your way**: nothing happens.
- **Push Button**: the stat is `basestat` (or a random one of charm, hitpoints, attack, defense, gold, gems). The amount is `goldchange` for gold, `hpchange`% of current hitpoints for hitpoints, otherwise 1. With probability about `goodevent`% the stat goes up, otherwise it goes down. If the loss would take the stat to 0 or below, nothing happens.
- Attack and defense changes are permanent.

## Settings
| Setting | Description | Default |
|---|---|---|
| basestat | Stat to base increase and decrease on (charm, hitpoints, attack, defense, gold, gems, or Random) | Random |
| goodevent | Percent chance the event will be good | 65 |
| goldchange | Amount to increase or decrease gold | 100 |
| hpchange | Percent to increase or decrease hitpoints | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| strangebox | Found the strange box this newday? | 0 |

## Hooks
- `newday` – resets `strangebox`.
- Event hook `forest` – chance 100 if not yet found today, else 0.

## Database & files
None.

## Notes
- The roll is `e_rand(0,100) <= goodevent`, so the real chance is slightly above the setting (66/101 at 65).
