# New Day Bar

`classic-lotgd/newdaybar.php` · **Category:** Stat Display · **Version:** 1.2 · **Author:** Joshua Ecklund
**Requires:** None
**Source:** newdaybar.zip from dragonprime-reborn.ca

## Summary
Adds a "Next day" countdown to the Personal Info stat panel, as text, as a small progress bar, or both.

## Resurrection compatibility
**Not planned for conversion.** The game already shows the time to the next new day in the page footer.

## What it does
- Shows the time until the next game day as "Hh MMm SSs" and/or a 70px bar showing how much of the current game day remains. If both are off it shows "hidden".

## Settings
| Setting | Description | Default |
|---|---|---|
| showtime | Show time to new day | 1 |
| showbar | Show time as a bar | 1 |

## Player preferences
None.

## Hooks
- `charstats`: sets the "Next day" stat.

## Database & files
None.

## Notes
- The countdown is formatted with `date()` on a number of seconds, so it is only correct when the PHP timezone is UTC (otherwise the hours are offset) and it wraps for game days longer than 24 real hours.
