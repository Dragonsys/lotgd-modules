# Stat Tracker

`classic-lotgd/stattracker.php` · **Category:** Stat Display · **Version:** 1.7 · **Author:** Dan Norton
**Requires:** None

## Summary
Records per-dragon-kill statistics for each player (fights, flawless rate, PvP results, base stats, days to kill) and shows them as a table from the player's bio. Useful for players planning dragon-point spending.

## What it does
- On a player's own bio (if `visible` is on), or on any bio for superusers with `SU_EDIT_USERS`, adds "View Statistical Analysis".
- The table has one row per tracked dragon kill, newest first: base attack, base defense, base HP, forest fights, % flawless, PvPs initiated, % PvPs won, days to DK ("In progress" for the current one). Paginated by `perpage`.
- Tracking:
  - Forest/travel fight won or lost: +1 fight; a win with no damage taken counts as flawless.
  - PvP win/loss: +1 PvP, +1 PvP win on victory.
  - Dragon kill: stores `dragonage` as the DK speed and starts a new row.
  - First new day after a DK (age 1): stores base attack/defense (minus level and gear) and base HP (max HP - 10).
- Arrays are initialised the first time any hook fires for a logged-in player; the first row is noted as possibly inaccurate.

## Settings
| Setting | Description | Default |
|---|---|---|
| visible | Can the players see their own stats? | Yes |
| perpage | DKs to show per page | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| numff | Forest fight tallies (serialized array, view only) | none |
| numflawless | Flawless forest fight tallies (view only) | none |
| numpvp | PvP tallies (view only) | none |
| numpvpwin | Won PvP tallies (view only) | none |
| basehp | Base HP after DK tallies (view only) | none |
| baseatk | Base attack after DK tallies (view only) | none |
| basedef | Base defense after DK tallies (view only) | none |
| dkspeed | DK speed tallies (view only) | none |
| numentries | Number of entries in the array minus 1 | 0 |
| initialized | Have the arrays been initialized? | No |

## Hooks
- `bioinfo`: adds the stats link.
- `battle-victory`: counts fights, flawless fights, PvPs and PvP wins.
- `battle-defeat`: counts fights and PvPs.
- `dragonkill`: records DK speed and opens a new row.
- `newday`: records base stats on the first day after a DK.

## Database & files
No tables; everything is stored as serialized arrays in module prefs. Reads `accounts`.

## Notes
- `id` is put into SQL unquoted (`WHERE acctid=$id`) in `stattracker_run`, and the run page does no permission check of its own; it relies on the link only being offered from `bioinfo` (core nav enforcement), so this is a code-quality issue rather than a player exploit.
- In `bioinfo`, `numentries` is read for the viewer, not the viewed character, so a superuser viewing someone else gets wrong page bounds.
- `static $runonce` is declared in both the victory and defeat cases of the same function; they share one variable, and PHP 8.3+ rejects duplicate static declarations as a compile error.
- The init check uses `$session['loggedin']` rather than `$session['user']['loggedin']`.
