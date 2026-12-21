# Power Bee

`classic-lotgd/powerbee.php` · **Category:** Forest Specials · **Version:** 2.1 · **Author:** Fliquid
**Requires:** None
**Source:** powerbee.zip from dragonprime-reborn.ca

## Summary
A tiny random event: a bee stings the player and temporarily raises their current hit points.

## Resurrection compatibility
**Not planned for conversion.** A tiny event that only raises the player's current hitpoints.

## What it does
- Forest event (weight 25) and travel event (weight 20).
- The player gains `level × minhitpoints` to `level × maxhitpoints` current hit points (default level×1 to level×5). Only current HP increase, not maximum HP, so the bonus can exceed the maximum until healed or the next day. The gain is written to the debug log.
- No choices; the event ends immediately.

## Settings
| Setting | Description | Default |
|---|---|---|
| minhitpoints | Minimum HP increase per level (1–5) | 1 |
| maxhitpoints | Maximum HP increase per level (1–5) | 5 |

## Player preferences
None.

## Hooks
- Event hook `forest` (25).
- Event hook `travel` (20).

## Database & files
None.

## Notes
- If `minhitpoints` is set above `maxhitpoints`, `e_rand` swaps them, so nothing breaks.
