# Sabu the Snakecharmer

`classic-lotgd/sabusnake.php` · **Category:** Village · **Version:** 1.02 · **Author:** Enhas, based on applebob by Chris Vorndran
**Requires:** None
**Source:** sabusnake.zip from dragonprime-reborn.ca

## Summary
A village shop where the player pays gems to a snakecharmer for a gamble: extra forest fights, extra PvP fights, or death by cobra.

## What it does
- "Sabu the Snakecharmer" appears in the market section of `sabusnakeloc`.
- Paying `gemcost` gems (default 10), up to `charmallowed` times a day (default 1), gives:
  - 1 in 4: +`ffgain` turns (default 10) and a buff (attack x (1 + ffgain/100), ffgain+10 rounds).
  - 1 in 4: +`pvpgain` PvP fights (default 1).
  - 2 in 4: death, losing all gold carried and 10% experience, with a news line.
- Without enough gems the player loses 10% of current hitpoints.

## Settings
| Setting | Description | Default |
|---|---|---|
| ffgain | Forest fights gained | 10 |
| pvpgain | PvP fights gained | 1 |
| gemcost | Cost in gems | 10 |
| charmallowed | Visits allowed per day | 1 |
| sabusnakeloc | Shop location | capital |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| charmtoday | Visits today | 0 |

## Hooks
- `village`: shop link.
- `newday`: resets visits.
- `changesetting`: follows village renames.

## Database & files
None.

## Notes
- After the daily limit, the page shows only a Leave link with no text.
