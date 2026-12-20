# Village Events

`classic-lotgd/villageevents.php` · **Category:** Village · **Version:** 20070207 · **Author:** Sixf00t4
**Requires:** None
**Source:** villageevents0.zip from dragonprime-reborn.ca

## Summary
Posts random atmospheric lines (a dragon flying over, an imp scuttling past, a goat nibbling a player's clothes) into village chat, posted by an NPC account the module creates. Uses removed `mysql_*` functions, so it does not run on PHP 7 or later.

## What it does
- **Install:** asks the admin for a password and creates an account with login `villageevents` (blank coloured name, level 15, 1000 HP/attack/defence), storing its id in `npcid`. Uninstall deletes that account.
- **On every village page view:**
  - It marks the NPC account as alive and last seen about 1.5 hours ago, puts it in `npcloc`, and deletes all mail sent to it. A hidden `lastupdate` setting was meant to throttle this, but it is always set to a time in the past, so these two queries run on every village page view.
  - It rolls 1 to `howmuch`; if the roll is below `basevalue` (12) it posts a random line from 14 options (3 configurable, 11 fixed; some name the viewing player) into the commentary section of the village the viewer is in, as the NPC. With `howmuch` 1500 that is about a 0.7% chance per page view.

## Settings
| Setting | Description | Default |
|---|---|---|
| npcloc | Where the NPC hangs out | capital |
| howmuch | How often events occur (1500 A Lot, 2000 Quite a Bit, 2500 Less, 3000 Seldom) | (none) |
| basevalue | Roll must be below this to post | 12 |
| comment1 | Custom commentary 1 | ::A dark shadow is cast on the ground as a dragon flies overhead |
| comment2 | Custom commentary 2 | ::An imp scuttles across the village square. |
| comment3 | Custom commentary 3 | ::A loud cry is heard coming from the forest. |
| npcid | NPC user id | (set on install) |
| name | NPC name | `& |

## Player preferences
None.

## Hooks
- `village`: NPC upkeep and random commentary.

## Database & files
Inserts into and deletes from `accounts`; updates the NPC account; deletes rows from `mail`; inserts into `commentary`.

## Notes
- Uses `mysql_query()` directly, which was removed in PHP 7; the module fails there.
- `howmuch` has no default. Until an admin saves the settings, the roll is between 0 and 1, which is always below `basevalue`, so a line is posted on every village page view.
- Lines are posted in whichever village the viewer is in, not only `npcloc`.
- The NPC's password is set from a plain text field on the install page and stored with the old md5(md5()) scheme. The NPC account is a real, loginable account with high stats.
- Comment text is inserted with double quotes around it; a player name containing `"` would break the query (core normally does not allow that character in names).
