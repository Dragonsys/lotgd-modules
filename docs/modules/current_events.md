# Display current events

`classic-lotgd/current_events.php` · **Category:** Calendar · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Shows an admin-written "Current Events" box with a day countdown in the village until a set end date.

## Resurrection compatibility
**Not planned for conversion.** The core MOTD and village text already cover it.

## What it does
- In the village, if `text` is set and `enddate` has not passed, a dashed red box shows "Current Events (Days left: N)" and the text.
- After the end date the box disappears automatically.

## Settings
| Setting | Description | Default |
|---|---|---|
| text | Current event text | (empty) |
| enddate | End of event | 2016-01-10 |

## Player preferences
None.

## Hooks
- `village` – shows the box.

## Database & files
None.

## Notes
- The code also has a `newday-intercept` branch (welcome page for 0-DK players that hands out starter items via `modules/inventory/lib/itemhandler.php`), but that hook is never registered, so it is dead code. It would also fail on PHP 8, since it calls `current_events_display()` without its required argument.
- The text is passed to `output()` as a format string, so a `%` in it can break the output.
