# TalentWagon

`classic-lotgd/talentwagon.php` · **Category:** Village · **Version:** 1.0 · **Author:** matt@mattmullen.net
**Requires:** None
**Source:** talentwagon.zip from dragonprime-reborn.ca

## Summary
A village job board where charming players perform as minstrel, actor, dancer or piper for gold; the job's charm requirement decides success or a humiliating failure.

## What it does
- "Talent Wagon" in the market section of the village set in `talentwagonloc`.
- Players need charm 4–40 to be hired. Two jobs are offered, chosen by the player's age in days: Minstrel, Actor, Dancer, Piper (types 0–3).
- First job of the day is free; further jobs cost 2 forest fights each (only offered with more than 1 turn left).
- Success if charm >= 5, 10, 15 or 20 (by job type): gold = 20 x ((type+1) x 2 + level), and a 2 in 3 chance of +1 charm if charm is at most 10/15/20/25.
- Failure: lose min(50 x level, half your gold) and 1 + half your current hitpoints.

## Settings
| Setting | Description | Default |
|---|---|---|
| justice | Amount of justice (1–10) | 5 |
| talentwagonloc | Where the talent wagon appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| workedtoday | Has the user worked today | 0 |

## Hooks
- `village` – wagon nav.
- `newday` – resets `workedtoday`.
- `changesetting` – follows a village rename.

## Database & files
None.

## Notes
- `justice` is never used.
- A failed job at very low hitpoints can leave the player at 0 or negative hitpoints while still alive.
- Since jobs can be repeated for 2 turns each, a player who meets the charm requirement can convert all forest fights into safe gold.
