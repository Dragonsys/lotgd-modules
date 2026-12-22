# Aloysius' Market

`classic-lotgd/aloysius.php` · **Category:** Village · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** aloysius.zip from dragonprime-reborn.ca

## Summary
A village trader who takes forest fights in exchange for a chance at one extra PvP fight. Once per day.

## Resurrection compatibility
**Not planned for conversion.** Aloysius' Market stays archived; I'm not converting it.

## What it does
- **Village nav** "Aloysius' Market" (fight nav section) in `aloc`, for players with at least `mindk` DKs.
- The player types how many forest fights to offer (at least `min`, default 10, and no more than they have).
- Chance of success = `basechance` + (amount − `min`) × `addchance` (default 10% + 1% per extra fight), compared to a 0–100 roll.
  - Success: +1 PvP fight; the offered turns are lost.
  - Failure: the turns are lost anyway.
  - Too few or too many turns offered: refused, no cost, and the daily use is not spent.
- Usable once per day (`used` resets at new day).

## Settings
| Setting | Description | Default |
|---|---|---|
| basechance | Base chance (%) to get a PvP (1–50) | 10 |
| addchance | Extra chance (%) per FF over the minimum (0–10) | 1 |
| min | Minimum FFs to offer | 10 |
| mindk | Minimum DKs before the shop appears | 0 |
| aloc | Market location | capital village |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| used | Used the market today | 0 |

## Hooks
- `newday`: resets `used`.
- `village`: market nav.
- `changesetting`: follows village renames.

## Database & files
None.

## Notes
- The amount is a POST value used without an integer cast. If an admin sets `min` to 0 or below, a negative amount passes the checks and *adds* turns.
- The village hook reads `$args['schema']` instead of `$args['schemas']`, so the nav heading's translation schema is wrong. Cosmetic only.
