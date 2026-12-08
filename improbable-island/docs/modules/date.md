# Kintian Date

`improbable-island/modules/date.php` · **Category:** General · **Version:** 1.0 · **Author:** Cousjava
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished in-game calendar (42-day months, 8-month years) that advances once per game day. It displays nothing and, because of a bug, the day never advances, so it has no practical use.

## What it does
- On each game day (`newday-runonce`) it is meant to add one to `day`; after day 42 it resets to 1 and advances `month`; after month 8 it resets to 1 and adds one to `year`.
- Nothing in the module shows the date to players; another module would have to read the settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| day | Current day of the month | 1 |
| month | Current month of the year | 1 |
| year | Current year | 500 |

## Player preferences
None.

## Hooks
- `newday-runonce`: advances the calendar.

## Database & files
None.

## Notes
- **Bug:** the new day value is saved with `set_module_pref("day", …)` instead of `set_module_setting`, so the `day` setting stays at 1 forever and the month/year never roll over. It also writes a stray "day" pref for whichever player triggered the run-once.
- `date_install()` does not return true.
- Nothing Island-specific; would run on stock core once the bug is fixed.
