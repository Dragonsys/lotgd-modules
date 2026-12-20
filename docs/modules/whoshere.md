# Who's Here

`classic-lotgd/whoshere.php` · **Category:** PQcomp · **Version:** 1.79 · **Author:** Lonny Luberts, updated by sixf00t4
**Requires:** None
**Source:** whoshere98.zip from dragonprime-reborn.ca

## Summary
Shows a "Who Else is here:" line listing other logged-in players who are on the same page (village, forest, inn, etc.) in the same city. Supports hiding players via the `hiddenplayers` module.

## What it does
- On every hooked page it records the current script name (e.g. `village.php`) as the player's location.
- If the page type is enabled in the settings, it prints "Who Else is here:" followed by other players who are logged in, active within the login timeout, in the same city and last seen on the same script. Names link to their bios (except in the forest, where they are plain text). In the superuser grotto it lists everyone online on the grotto page regardless of city.
- With `hiddenplayers` active, hidden players are left out for normal players and shown with "-hidden" to staff.
- At each player's new day it logs out (sets `loggedin = 0`) every account whose last activity is older than the login timeout.

## Settings
| Setting | Description | Default |
|---|---|---|
| village | Active in the village | 1 |
| forest | Active in the forest | 1 |
| gardens | Active in the gardens | 1 |
| graveyard | Active in the graveyard | 1 |
| gypsy | Active at the gypsy | 1 |
| inn | Active in the inn | 1 |
| lodge | Active in the lodge | 1 |
| stables | Active in the stables | 1 |
| rock | Active at the rock | 1 |
| superuser | Active in the grotto | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| playerloc | Player location (script name) | (empty) |

## Hooks
- `forest`, `village`, `gardens`, `graveyard`, `gypsy`, `inn`, `lodge`, `stables`, `rock`, `header-superuser`: record location and print the list.
- `header-news`: records location only (news is excluded from display).
- `newday`: logs out stale accounts.

## Database & files
No tables. Queries `accounts` and `module_userprefs` on every hooked page view (one query per listed player).

## Notes
- The player's name is put into SQL unescaped (`name <> '...'`), so a name or title containing a quote would break the query.
- The shades branch exists in the code, but no `shades` hook is registered and there is no `shades` setting, so it never runs.
- The ", " / " & " separators are based on a count that can differ from the number of names actually printed, so punctuation can be off.
