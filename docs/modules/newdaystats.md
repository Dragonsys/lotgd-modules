# New Day Info in Stats

`classic-lotgd/newdaystats.php` · **Category:** Stat Display · **Version:** 0.01 · **Author:** Derek0
**Requires:** None
**Source:** newdaystats.zip from dragonprime-reborn.ca

## Summary
Shows the real time remaining until the next game day in the stat panel.

## Resurrection compatibility
**Not planned for conversion.** The game already shows the time to the next new day in the page footer.

## What it does
- Adds "Next New Day" under "Vital Info" in the character stats, formatted like "5h, 12m, 03s (real time)".

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats`: adds the stat.

## Database & files
None.

## Notes
- Uses `date()` on a seconds count, so the hours are wrong unless the PHP timezone is UTC.
- Install/uninstall print status messages.
