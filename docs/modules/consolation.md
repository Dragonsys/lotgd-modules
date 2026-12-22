# Consolation Prize

`classic-lotgd/consolation.php` · **Category:** Graveyard · **Version:** 0.1 · **Author:** dying
**Requires:** None
**Source:** consolation.zip from dragonprime-reborn.ca

## Summary
A small graveyard extra for players who end up with exactly 99 favor with Ramius and no torments left.

## Resurrection compatibility
**Not planned for conversion.** It only helps in one very narrow case.

## What it does
- **Ramius's favors menu**: if the player has exactly 99 favor and 0 torments, adds "Ask for a Consolation Prize".
- Taking it shows a short story (a stuffed bunny given to the ghost children), then sets favor to 0, gives `tormentsgiven` torments, and fully restores soul points (5 x level + 50). Logged to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| tormentsgiven | Torments given with the prize (1–50) | 10 |

## Player preferences
None.

## Hooks
- `ramiusfavors`: prize nav.

## Database & files
None.

## Notes
- The run page does not recheck the 99-favor condition; it relies on the nav only appearing then.
