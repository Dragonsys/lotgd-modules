# Lightbringer's Lament

`classic-lotgd/lament.php` · **Category:** Village · **Version:** 1.1 · **Author:** Lightbringer, debugged by DaveS
**Requires:** None
**Source:** lament0.zip from dragonprime-reborn.ca

## Summary
A village shrine where players pay gold for a random aura: rarely a strong fighting buff, sometimes a small heal, sometimes a cowardice curse.

## What it does
- "Lightbringer's Shrine" appears in the market section of the village set by `shrineloc`.
- Each approach costs `cost` gold (default 100), up to `shrineallowed` times a day (default 3).
- Outcome per visit: 10% – "Favour of the Gods" buff for 25 rounds (defense ×1.10, attack ×1.03). Otherwise 25% (of the remaining) – "Cowardice Aura", defense ×0.95 for 25 rounds, and no more visits today. Otherwise hitpoints ×1.05 if not above 110% of max.
- Visit counter resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| shrineallowed | Times the player may visit the shrine per day | 3 |
| cost | Price to visit the shrine | 100 |
| shrineloc | Where the shrine is located | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| shrinetoday | Visits today | 0 |

## Hooks
- `village` – shrine nav.
- `newday` – resets the visit counter.
- `changesetting` – follows a village rename.

## Database & files
None.

## Notes
- `elseif ($op="approach")` is an assignment, not a comparison; it works only because it is the last branch.
- `httpget(op)` uses a bare constant (fatal on PHP 8).
- The heal multiplies hitpoints by 1.05 without rounding, leaving a fractional HP value.
