# Elite Hindrance

`classic-lotgd/elitehindrance.php` · **Category:** Administrative · **Version:** 1.02 · **Author:** RPGee.com
**Requires:** None
**Source:** elitehindrance.zip from dragonprime-reborn.ca

## Summary
Difficulty scaling for veteran players: once a player passes a dragon-kill threshold, every enemy they fight gets a percentage boost to attack and defence that grows with further dragon kills.

## What it does
- On each new day, if the player's dragon kills exceed `dklimit` (default 50), an invisible, permanent-for-the-day buff is applied:
  - enemy attack × (1 + floor((DK − dklimit) / attinc) × attper / 100)
  - enemy defence × (1 + floor((DK − dklimit) / definc) × defper / 100)
- With defaults, enemies get +0.5% attack and defence per dragon kill above 50 (e.g. DK 150 → +50%).
- Optionally applies in PvP (`pvp`) and training (`train`).

## Settings
| Setting | Description | Default |
|---|---|---|
| dklimit | DK at which hindrance takes effect | 50 |
| pvp | Apply in PvP? | 0 |
| train | Apply in training? | 0 |
| attper | Increase enemy attack by this percentage (0–3) | .5 |
| attinc | Add attack increase every X DKs | 1 |
| attmax | Maximum attack increase percentage (0 = no max) | 0 |
| defper | Increase enemy defence by this percentage (0–3) | .5 |
| definc | Add defence increase every X DKs | 1 |
| defmax | Maximum defence increase percentage (0 = no max) | 0 |

## Player preferences
None.

## Hooks
- `newday` – applies the `elitehindrance` buff.

## Database & files
None.

## Notes
- The training flag is read as `training` but the setting is named `train`, so the buff never applies in training.
- The maximum check compares the fractional adjustment (e.g. 0.5) with the percentage setting (e.g. 50), so the cap only kicks in far above the intended value; it effectively does nothing.
- `attinc`/`definc` of 0 would divide by zero.
- Inspired by the Farmie Help module (`farmiehelp`), which does the reverse for new players.
