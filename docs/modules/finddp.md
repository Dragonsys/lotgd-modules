# Find Donation Points

`classic-lotgd/finddp.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Daniel Kalchev
**Requires:** None
**Source:** finddp.zip from dragonprime-reborn.ca

## Summary
A one-screen forest/travel event in which the player simply finds donation (Lodge) points. A free-points giveaway; consider the effect on the Hunter's Lodge economy before enabling.

## Resurrection compatibility
**Not planned for conversion.** This event isn't on my conversion list.

## What it does
- Random event in the forest (weight 100) and while travelling (weight 20).
- The player finds 1 to `maxpoints` donation points (default 10), added to `donation`. Logged in the debug log.
- No choices or costs. There is no limit: it can happen any number of times.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxpoints | Maximum points the player can find | 10 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).
- Event hook `travel` (chance 20).

## Database & files
None.

## Notes
- Adds to the lifetime `donation` total (not just spendable points), so it also affects anything keyed on total donations.
