# Remove News

`classic-lotgd/rmvnews.php` · **Category:** Administrative · **Version:** 0.11 · **Author:** Chris Vorndran
**Requires:** None
**Source:** rmvnews.zip from dragonprime-reborn.ca

## Summary
Admin tool: adds a "Remove News" link to player bios that deletes every news entry belonging to that character.

## Resurrection compatibility
**Not planned for conversion.** Its staff link goes back to `superuser.php`, which moves into `staff/` in game 2.0.0 with no redirect from the old address, so the link would break. I'm not keeping it going, and I removed the converted copy.

## What it does
- On a player's bio, users with Edit Users rights see "Superuser > Remove News".
- A confirmation page asks "Yes"; on yes, all rows in `news` with that `accountid` are deleted and the SQL is shown via `debug()`.

## Settings
None.

## Player preferences
None.

## Hooks
- `bioinfo`: the superuser link.

## Database & files
Deletes from the `news` table.

## Notes
- The run page does not check superuser rights again. It is protected only because the game lets a player follow just the links it offered, and only superusers are offered this one.
- Deletion is permanent and has no undo.
