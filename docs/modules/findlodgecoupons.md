# Find Lodge Coupons

`classic-lotgd/findlodgecoupons.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** umk, based on Find Gold by Eric Stevens
**Requires:** None
**Source:** findlodgecoupons.zip from dragonprime-reborn.ca

## Summary
A village event where someone hands out flyers that turn out to be coupons for Lodge (donation) points.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Random village event (weight 25).
- 80% chance: the player gets between `minlcoupons` and `maxlcoupons` donation points (default 10–50). Logged in the debug log.
- 20% chance: the flyers have run out and nothing happens.
- No daily limit.

## Settings
| Setting | Description | Default |
|---|---|---|
| minlcoupons | Minimum lodge points to find (0–100) | 10 |
| maxlcoupons | Maximum lodge points to find (20–150) | 50 |

## Player preferences
None.

## Hooks
- Event hook `village` (chance 25).

## Database & files
None.

## Notes
- Adds to the lifetime `donation` total, like finddp.
