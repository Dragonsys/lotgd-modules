# Bloodlust

`classic-lotgd/rbufftroll.php` · **Category:** Racial Buff · **Version:** 1.0 · **Author:** Jason Tomlinson
**Requires:** `pktrack` (not declared; it reads that module's `count` pref)
**Source:** rbufftroll.zip from dragonprime-reborn.ca

## Summary
A racial bonus (intended for Trolls) that adds attack based on the player's number of PvP kills. It edits the permanent attack stat directly.

## What it does
- Applies only to players whose race equals `availablerace1` (default Troll).
- On every village page view: bonus attack = round(PvP kills / `pksperattgained`) (default 1 per 3 kills), where PvP kills come from the `pktrack` module's `count` pref. The difference from the previously applied bonus is added to `attack`, and a display-only buff "Bloodlust (+N Attack)" shows the current bonus.

## Settings
| Setting | Description | Default |
|---|---|---|
| pksperattgained | Number of player kills for each attack point | 3 |
| availablerace1 | Which race | Troll |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| attgained | Attack points currently granted by Bloodlust | 0 |

## Hooks
- `village` — recalculates the bonus.

## Database & files
None.

## Notes
- Without `pktrack` installed the kill count is always 0 and nothing happens.
- **Attack drift:** the bonus is written into `attack`. After a dragon kill resets attack, `attgained` is not reset, so the next village visit subtracts the old bonus again and the player ends up below normal until the kill count catches up. Changing race keeps the bonus applied forever.
- `availablerace1` is declared as `float` even though it holds a race name.
