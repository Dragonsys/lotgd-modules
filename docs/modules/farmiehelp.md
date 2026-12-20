# Farmie Help

`classic-lotgd/farmiehelp.php` · **Category:** Administrative · **Version:** 1.01 · **Author:** Enhas
**Requires:** None
**Source:** farmiehelp.zip from dragonprime-reborn.ca

## Summary
Makes the game a little easier for new players: characters with few or no dragon kills get a hidden buff that weakens every enemy they fight.

## What it does
- On each new day, players with dragon kills ≤ `dklimit` (default 0, i.e. before their first DK) get an invisible all-day buff: enemy attack reduced by `attackpercent`% and enemy defence by `defensepercent`% (default 10% each).
- Applies in training fights; applies in PvP only if `pvpapply` is on.

## Settings
| Setting | Description | Default |
|---|---|---|
| dklimit | DK limit for receiving help (0–4) | 0 |
| attackpercent | Percent to decrease enemy attack by (0–25) | 10 |
| defensepercent | Percent to decrease enemy defence by (0–25) | 10 |
| pvpapply | Will players also get the help in PvP fights | 0 |

## Player preferences
None.

## Hooks
- `newday` – applies the `farmiehelp` buff.

## Database & files
None.

## Notes
- `elitehindrance` is the reverse idea for veteran players.
