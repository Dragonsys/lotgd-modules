# New Day Indicator

`classic-lotgd/newDayIndicator.php` · **Category:** Quality of Life · **Version:** 1.0.0 · **Author:** Joshua Ecklund, Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
Adds a countdown to the next game day after the clock line in village descriptions. Small and harmless; works on stock 1.1.x as long as the village passes a `clock` entry to `villagetext`.

## Resurrection compatibility
**Not planned for conversion.** The game already shows the time to the next new day in the page footer.

## What it does
In every village, the clock text gets " That means a new day is in HHh MMm SSs!" appended, using `secondstonextgameday()`. Line breaks in the original clock text are replaced by spaces.

## Settings
None.

## Player preferences
None.

## Hooks
- `villagetext` – rewrites `$args['clock']` with the countdown.

## Database & files
None.

## Notes
- The countdown is formatted with `date("H\h i\m s\s", ...)`, which uses the server time zone; on a server not set to UTC the hours will be offset.
- Leaves a `debug()` call in place that prints the minutes to superusers with debug output on.
