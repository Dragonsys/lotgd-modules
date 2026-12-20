# Tynan the Bodybuilder

`classic-lotgd/tynan.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
A gym where players spend forest fights to shift stats between attack, defense and max hitpoints. Gains are temporary and fade by 20% each day.

## What it does
- Adds "Tynan's Gym" to the fight nav section of every village (if `all_locs`), or only in `gymloc`.
- Each workout costs 1 forest fight. Options:
  - **Train Muscles from Tone**: +1 attack, -10 max HP and -10 current HP.
  - **Train Agility from Tone**: +1 defense, -10 max HP and -10 current HP.
  - **Train Tone from Muscles**: +10 max HP and current HP, -1 attack.
  - **Train Tone from Agility**: +10 max HP and current HP, -1 defense.
- Limits: muscle/agility training needs at least 10 HP of carry-over HP (extra HP plus dragon-point HP, after the `hprecalc` hook) and more than 10 current HP. Tone training needs attack (or defense) at least level + weapon damage (or armor) + 1.
- The totals are applied as a permanent `tynanSTAT` buff using temporary stat changes.
- At each new day all three totals are multiplied by 0.8 (to 2 decimals) and re-applied; once a value stops changing it is set to 0.
- In PvP, the defender's Tynan bonuses are added to their stats.

## Settings
| Setting | Description | Default |
|---|---|---|
| all_locs | Does Tynan's appear everywhere? | Yes |
| gymloc | Where does the gym appear? | the capital (`villagename`) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| defense | Defense points gained | 0 |
| attack | Attack points gained | 0 |
| hitpoints | Hitpoints gained | 0 |

## Hooks
- `village`: adds the gym nav.
- `newday` (priority 10): decays and re-applies the gains.
- `changesetting`: keeps `gymloc` in step with a renamed capital.
- `pvpadjust`, `adjuststats`: add the target player's gains to their PvP stats.

## Database & files
None.

## Notes
- Uses `each()`, removed in PHP 8; the muscles and agility options will fatal there.
- Superusers with debug output see the buff named "DEBUG:tynanSTAT"; for others it is unnamed.
