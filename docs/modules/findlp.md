# Find Lodge Points

`classic-lotgd/findlp.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** umk, based on Find Gold by Eric Stevens
**Requires:** None
**Source:** findlp.zip from dragonprime-reborn.ca

## Summary
Forest/travel event in which the player finds a coupon worth Lodge (donation) points. Forest twin of Find Lodge Coupons.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Random event in the forest (weight 100) and while travelling (weight 20).
- 80% chance: the player gets between `minlpoints` and `maxlpoints` donation points (default 10–50). Logged in the debug log.
- 20% chance: the coupon is torn in half and nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| minlpoints | Minimum lodge points to find (0–100) | 10 |
| maxlpoints | Maximum lodge points to find (20–150) | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).
- Event hook `travel` (chance 20).

## Database & files
None.

## Notes
- Adds to the lifetime `donation` total. With a forest weight of 100 this can hand out a lot of Lodge points.
