# Library Module for Date mechanics (on/off) for use in modules

`classic-lotgd/datemanager.php` · **Category:** Libraries · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** NB-Core/modules (general)

## Summary
A helper library with no game content. Seasonal modules (Halloween Ghosts, Winter Snow on HP) use it to check whether today falls inside a yearly date window. Install and activate it if one of those modules is used.

## Resurrection compatibility
**Not planned for conversion.** It is a date helper with no content of its own, and only unconverted seasonal modules use it.

## What it does
Provides functions for other modules; players and admins see nothing.

- `datemanager_datevalid($date)`: true if `$date` is `MM-dd` with month 1–12 and day 1–31.
- `datemanager_datecheck($start, $end, $lenientDays)`: returns 1 if now is inside the window (start day 00:00 to end day 23:59:59), 2 if inside the extra leniency days after the end, 0 if outside, -1 on an invalid date (also printed with `debug()`).
- `datemanager_normalize_window($start, $end, $now, $lenientDays)`: returns the start/end `DateTimeImmutable` for the current occurrence. Windows that cross New Year (end before start) are handled, and just after New Year the previous year's window is used while it (plus leniency) is still running.
- `datemanager_get_time_remaining($start, $end, $lenientDays)`: `DateInterval` until the end of the window (plus leniency), or null if not active.
- `datemanager_format_countdown($interval)`: "X days, Y hours, Z minutes" (translated).

## Settings
None.

## Player preferences
None.

## Hooks
None (a `newday` hook is commented out in the install function).

## Database & files
None.

## Notes
- Uses PHP 7.1+ syntax (scalar type hints, nullable types). Dates are compared in the server's PHP time zone.
- `datemanager_datevalid()` does not reject impossible dates like 02-30 or 04-31; `DateTimeImmutable::createFromFormat` then rolls them into the next month.
