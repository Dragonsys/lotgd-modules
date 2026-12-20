# TravelAgent Module

`classic-lotgd/travelagent.php` · **Category:** Travel · **Version:** 1.1 · **Author:** WebPixie, based on Shannon Brown's Hitch mod
**Requires:** None (works with the core `cities` module)
**Source:** travelagent_98.zip from dragonprime-reborn.ca

## Summary
Lets players who have used up both their free travels and their forest fights pay gold for a coach ride to another village, with a small risk of being robbed, wounded or killed on the way.

## What it does
- On the travel page (`pre-travel`), if the player has no free travels left (per `count-travels`) and 0 forest fights, a "Pay for Ride" link appears under "Travel Agent".
- The ticket costs `basecost` + `cost` × level gold (default 500 + 50 per level). The player picks any other village.
- Roll 1–100 after paying:
  - At or below `danger` / 3 (default about 1.7%): killed by robbers, losing 5% experience.
  - At or below `danger` (default 5%): wounded (HP cut to 10%, minimum 1) and left in the starting village; the fare is not refunded.
  - Otherwise: arrives in the chosen village.

## Settings
| Setting | Description | Default |
|---|---|---|
| danger | Chance of being hurt or killed (%) | 5 |
| basecost | Base cost of a ticket | 500 |
| cost | Additional cost per level | 50 |

## Player preferences
None.

## Hooks
- `pre-travel` – shows the Pay for Ride link.
- `charstats` – registered but not handled.

## Database & files
None.

## Notes
- The `pre-travel` handler replaces the hook's `$args` with the result of `count-travels` and returns that, so any data other modules put in `pre-travel` args is lost.
