# Revive Serum

`classic-lotgd/revive.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** tourneylock 1.0
**Source:** revive.zip from dragonprime-reborn.ca

## Summary
Tournament add-on: a Lodge item that lets a dead player come back from the Shades with a new day, limited to five purchases per tournament. A bug makes it free.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Lodge item whose purpose is an extra full new day from the Shades. Details: Sends the player to newday.php; resurrection_newday_eligible() allows one new day per game day (lib/newday_daily.php:126-131), otherwise "Your normal New Day is already complete" (lib/newday_daily.php:193-199). (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Lodge:** "Revive Serum (N points)" priced at `serumcost` (default 100). A player can carry one at a time and buy at most five (`serumcount`).
- **Shades:** owners get "Use Revive Serum", which consumes it and sends them to `newday.php` for a full new day.
- Adds a line to the lodge points description.

## Settings
| Setting | Description | Default |
|---|---|---|
| serumcost | Serum cost in points | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| serum | Player owns a serum | 0 |
| serumcount | Total number bought | 0 |

## Hooks
- `lodge`: purchase link.
- `pointsdesc`: description line.
- `shades`: use link.

## Database & files
None.

## Notes
- **Bug:** inside the run function the price variable `$serumcost` is never set (it reads a non-existent `cost` setting into `$cost`), so the purchase check always passes and no points are deducted. The serum is free (still limited to one at a time and five total).
- `serumcount` is never reset by this module; presumably tourneylock does that between tournaments.
