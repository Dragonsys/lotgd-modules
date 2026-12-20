# Find Donation Points

`classic-lotgd/finddp.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Daniel Kalchev
**Requires:** None
**Source:** finddp.zip from dragonprime-reborn.ca

## Summary
A one-screen forest/travel event in which the player simply finds donation (Lodge) points. A free-points giveaway; consider the effect on the Hunter's Lodge economy before enabling.

## What it does
- Random event in the forest (weight 100) and while travelling (weight 20).
- The player finds 1 to `maxpoints` donation points (default 10), added to `donation`. Logged in the debug log.
- No choices or costs. The original had no limit and could happen any number of times; the converted module (2.1.0) caps
  what a player can find per dragon kill with `dkcap` (default 25, 0 = no limit) and stops offering the event at the cap.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxpoints | Maximum points the player can find | 10 |
| dkcap | Most points a player can find per dragon kill (0 = no limit); added in converted 2.1.0 | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| found | Points found since the last dragon kill; added in converted 2.1.0 | 0 |

## Hooks
- Event hook `forest` (chance 100).
- Event hook `travel` (chance 20).
- Converted 2.1.0 also hooks `dragonkill` (resets `found`) and `collect-events` (chance 0 at the cap).

## Database & files
None.

## Notes
- Adds to the lifetime `donation` total (not just spendable points), so it also affects anything keyed on total donations.
