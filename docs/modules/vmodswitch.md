# Village module switcher

`classic-lotgd/Vmodswitch.php` · **Category:** Village · **Version:** 1.1.1 · **Author:** Simon Welsh
**Requires:** None
**Source:** Vmodswitch.tar.gz from dragonprime-reborn.ca

## Summary
Adds variety to the village by picking a few random village modules each server day and either hiding them (so they are "closed" that day) or showing only them. The module file name is `Vmodswitch.php` (capital V).

## What it does
- Each server new day it picks `amount` (default 3) random modules that hook into `village`, skipping those listed in `ignore` (wildcards with `%` allowed) and itself. The picks are stored in the `modules` setting.
- On village pages:
  - `what` = 1 (blocked): the picked modules are blocked, so their village navs and text do not appear.
  - `what` = 2 (unblocked): all modules are blocked except the picked ones, the ignore list and this module; a second village hook at priority 100 lifts the blocks again afterwards.

## Settings
| Setting | Description | Default |
|---|---|---|
| amount | Number of modules to pick per day | 3 |
| what | Pick modules to be blocked (1) or unblocked (2) | 1 |
| ignore | Comma-separated modules never picked (`%` wildcard) | extlinks,pvp%,race%,stafflist,tutor,weather |
| modules | Modules picked today (view only) | serialized empty array |

## Player preferences
None.

## Hooks
- `village` (priority 1): applies the blocks.
- `village` (priority 100, only when `what` = 2): `Vmodswitch_clear_bans` unblocks everything.
- `newday-runonce`: picks the day's modules.

## Database & files
Reads `module_hooks`.

## Notes
- Uses `mysql_real_escape_string()`, removed in PHP 7, so the daily pick fails on modern PHP.
- In mode 2 the ignore list is unblocked by literal name, so wildcard entries such as `pvp%` are not unblocked.
- Blocking a module in mode 2 hides every other village module (shops, inn links from modules, and so on) except the day's picks.
