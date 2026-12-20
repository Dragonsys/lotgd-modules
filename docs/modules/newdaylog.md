# Newday Log

`classic-lotgd/newdaylog.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** newdaylog.zip from dragonprime-reborn.ca

## Summary
Writes a snapshot of each player's key stats to the debug log at every new day, to help admins trace cheating or bugs.

## Resurrection compatibility
**Not planned for conversion.** A developer helper that only writes stats to the debug log.

## What it does
- At each new day (hook priority INT_MAX, so after other new-day modules) adds a debuglog line: name, level, DKs, gold, gems, max HP, weapon damage, armor defense, favor and mount id.

## Settings
None.

## Player preferences
None.

## Hooks
- `newday` (priority INT_MAX): writes the log entry.

## Database & files
Writes to the core `debuglog` table (one row per player new day).

## Notes
- Adds a debuglog row for every new day of every player; on busy servers prune the debug log regularly.
