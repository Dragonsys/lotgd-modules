# Easter Egg

`classic-lotgd/easteregg.php` · **Category:** Forest Specials - Holiday · **Version:** 1.0 · **Author:** Robert
**Requires:** None
**Source:** easteregg_v1x.zip from dragonprime-reborn.ca

## Summary
A forest special where the player finds a painted egg. During the configured Easter window it pays gold (or rarely gems); outside it, nothing happens.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- Forest special event (weight 100, all year round – only the reward is date-limited).
- **Pick it up**: if the current time is between `daystart` and `daystart + daylasts`:
  - 1 in 10: the egg breaks and contains `findgem` gems.
  - 9 in 10: the Easter Bunny thanks you with a random `mingold`–`maxgold` gold.
  - Outside the window: it is just a painted egg, no reward.
- **Leave it there**: nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| daystart | What day is Easter this year – event is active? | 2006-04-16 00:00:00 |
| daylasts | How long does this event last | 24 hours |
| mingold | Min gold Easter bunny pays (5–100) | 25 |
| maxgold | Max gold Easter bunny pays (25–500) | 100 |
| findgem | Gems found on the rare (10%) outcome | 1 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the encounter (chance 100).

## Database & files
None.

## Notes
- The event fires every day of the year even though it only rewards during the window; admins should deactivate it outside Easter or change the event chance.
- `daystart` must be updated by hand each year.
- The "leave it" and out-of-window branches do not clear `specialinc`; core forest.php's empty-nav fallback returns the player to the forest.
