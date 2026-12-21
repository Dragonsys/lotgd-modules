# Recent Players List

`classic-lotgd/recentplayers.php` · **Category:** Village · **Version:** 1.2 · **Author:** Joshua Ecklund
**Requires:** None
**Source:** recentplayers.zip from dragonprime-reborn.ca

## Summary
A "Most Recent Players" page listing who has been online most recently, linked from the village, the login screen and the Warrior List. Visible to logged-out visitors too.

## Resurrection compatibility
**Not planned for conversion.** It only lists who was online most recently; the Warrior List already has a Last On column.

## What it does
- Links: village "Info" section, login page "Game Functions", Warrior List footer.
- Lists up to `howmany` (default 10) unlocked accounts ordered by last activity: number, name, level, race, sex, optional alive status (`showalive`), and "Last On" ("Now" if currently logged in and not timed out, otherwise a relative date).
- Superusers can be hidden with `showadmin`.
- Superuser viewers see an extra "Last Hit" column.
- Logged-in viewers get a mail icon and bio link per player. Navs: village or graveyard, login screen (logged out), "Currently Online" and "Refresh".

## Settings
| Setting | Description | Default |
|---|---|---|
| howmany | How many players on the list (0–25) | 10 |
| showalive | Show whether players are alive? | 0 |
| showadmin | Show super-users on the list? | 1 |

## Player preferences
None.

## Hooks
- `village`, `index`, `footer-list` — adds the link.

## Database & files
Reads `accounts`.

## Notes
- The superuser "Last Hit" column is computed from `laston`, not `lasthit`, so it repeats the last-on time.
- Shows player activity times to anonymous visitors; some admins may consider that a privacy concern.
- Names are passed through `output()`, so `%` in a name can garble the line.
