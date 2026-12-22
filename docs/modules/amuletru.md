# Amulet of Ru

`classic-lotgd/amuletru.php` · **Category:** Lodge · **Version:** 1.02 · **Author:** Enhas, based on racestorm by Chris Vorndran
**Requires:** None
**Source:** amuletru.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge item bought with donation points. For a few game days it gives extra forest turns and a small attack/defense buff each new day, then disappears.

## Resurrection compatibility
**Not planned for conversion.** A renamed rework of `fingol`, the original Lodge amulet.

## What it does
- **Lodge**: "Buy an Amulet of Ru (N points)" when the player has no amulet. Costs `cost` donation points (default 150). If the player lacks points they are told so.
- Nothing happens on purchase day. On each following new day the amulet:
  - gives 1–3 extra forest turns;
  - applies a permanent-for-the-day buff with attack +5–10% and defense making up the rest of 15% (e.g. +7% attack, +8% defense). Whether it works in PvP and training is set by `pvpapply` and `trainapply`.
- After `days` new days (default 3) the amulet vanishes on the next new day and can be bought again.
- Listed in the Lodge's points description.

## Settings
| Setting | Description | Default |
|---|---|---|
| days | Number of game days the amulet will last (1–10) | 3 |
| cost | Amulet cost in Lodge / Donation points | 150 |
| trainapply | Will the amulet help in training / master fights | Yes |
| pvpapply | Will the amulet help in PvP fights | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasamulet | Does this player have an amulet | No |
| amuletdays | Number of days this player has had the amulet | 0 |

## Hooks
- `newday`: counts days, applies turns and buff, or removes the amulet.
- `pointsdesc`: Lodge price list entry.
- `lodge`: purchase nav.

## Database & files
None.

## Notes
- The `yes` step does not check points again; it counts on the navigation leading from `start`.
