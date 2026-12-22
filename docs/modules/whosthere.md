# Who's There

`classic-lotgd/whosthere.php` · **Category:** General · **Version:** 0.0.2 · **Author:** Lonny Luberts, Sixf00t4, modified heavily by MarcTheSlayer
**Requires:** None (core file edits required)
**Source:** whosthere_v0.0.2.zip from dragonprime-reborn.ca

## Summary
A rewrite of "Who's Here" that lists the other players currently at a chat section, shown above that section's commentary. Staff can hide players so they appear offline. Needs several core file edits.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** The list of who is at a chat section ports fine, but hiding players from the warrior list and bio needs hooks the core never fires. The main display can use `blockcommentarea` and `viewcommentary` (`lib/commentary.php:240,262,564`). The warrior list is the problem: `list.php` fires no module hook at all (there is no `warriorlist`), `bio.php:48` ignores the `biotop` return value, and no `sectionname` hook exists. So the "hide players as offline" feature cannot work in the warrior list or bio without core edits. The core paths are in the Resurrection v1.1.0 source.

## What it does
- When a commentary section listed in `list` is displayed, the player's location is set to that section name, and "Who Else is here:" lists other logged-in players (active within the login timeout) at the same section, with links to their bios. In clan halls only clan members are listed.
- **Hiding** (if `hide` is on): users with SU_EDIT_USERS get "Hide Them"/"Unhide Them" navs on a player's bio. Hidden players are left out of the list for normal players (shown with "-hidden" to staff), shown as offline on their bio and in the warrior list, and left out of the "Characters Online" sidebar list.
- **Dead locations**: when a player views the `shades` or `valhalla` section, their location is changed to `shade_name` / `valhalla_name` and the old village is stored; at the next new day they are put back in the village they died in.
- At each player's new day it logs out (`loggedin = 0`) every account whose last activity is older than the login timeout.
- **Install**: `modules/whosthere/README.txt` gives core edits to `bio.php` (use the return value of the `biotop` hook), `list.php` (add a `warriorlist` hook), `village.php`, `lib/commentary.php` (add the `sectionname` hook in `commentdisplay()`) and optionally `modules/valhalla.php`. The first four are required. The display only works for chat shown via `commentdisplay()`, not `viewcommentary()`.

## Settings
| Setting | Description | Default |
|---|---|---|
| list | Commentary section names where the list appears (one per line) | superuser, inn, village, village-Dwarf/Elf/Human/Troll/Vampire, village-icetown, village-citygeneric1, village-newbie, shade, valhalla, grassyfield, veterans, hunterlodge, gardens |
| hide | Allow players to be hidden | 0 |
| shade_name | Location name for players in the shades ("The Shades" with ramiusnpc) | Shades |
| valhalla_name | Location name for players in Valhalla | Valhalla |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| playerloc | Player location (section name) | (empty) |
| deadloc | Village the player died in | (empty) |
| hidden | Hide player from name list | 0 |

## Hooks
- `sectionname` (custom, from the commentary edit): sets location and prints the list.
- `bioinfo`: staff hide/unhide links.
- `biotop`: marks hidden players as offline on their bio.
- `onlinecharlist`: replaces the "Characters Online" sidebar list.
- `warriorlist` (custom, from the list.php edit): marks hidden players offline.
- `newday`: logs out stale accounts and restores the death village.

## Database & files
No tables. Helper files in `modules/whosthere/dohook/` (one per hook). Install instructions: `modules/whosthere/README.txt`.

## Notes
- With `hide` on, the `onlinecharlist` query has a stray comma before `WHERE` (SQL error), and even fixed it would only list players who have a `hidden` pref row, so the online list breaks when hiding is enabled.
- The dead-location code checks for section `shades`, but the default list (and the core shades chat) uses `shade`, so with defaults the location is never switched.
- `onlinecharlist.php` calls `define('ALLOW_ANONYMOUS', TRUE)` inside a hook, which has no useful effect there.
