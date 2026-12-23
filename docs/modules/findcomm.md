# Finding Commentary

`classic-lotgd/findcomm.php` · **Category:** Administrative · **Version:** 1.02 · **Author:** Chris Vorndran
**Requires:** None
**Source:** findcomm.zip from dragonprime-reborn.ca

## Summary
Moderator tool to look up every commentary post a given player has made, grouped by commentary section, and delete selected posts.

## Resurrection compatibility
**Not planned for conversion.** A moderator tool for finding and deleting one player's chat posts, left unconverted.

## What it does
- Players with SU_EDIT_COMMENTS get "Find User Comments" under Actions in the Grotto, and under "Superuser" on any player's bio page (that link goes straight to the player).
- Search: type a name; the module matches name or login with a loose pattern (each typed character separated by `%`), showing up to 25 matching players.
- Player view: a table of each section the player has posted in, with all their comments (relative time and text) and a checkbox per comment. "Delete" removes the ticked comments; each deleted row is first copied to the `moderatedcomments` table (moderator id, date, serialized comment), like core moderation.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: Grotto link for comment moderators.
- `biostat`: link from a player's bio.

## Database & files
Reads `accounts`, `clans`, `commentary`; deletes from `commentary`; inserts into `moderatedcomments`.

## Notes
- `findcomm_run()` has no `check_su_access()`; access relies on the nav only being offered to moderators (forced navigation blocks others).
- The search name (POST) and the checkbox keys `del[...]` (POST) go into SQL without escaping. Only moderators can submit these forms, but it is still an SQL injection point on PHP 5.4+.
- Comment text is printed with HTML enabled (`output_notl(..., true)`), so any HTML stored in a comment would be rendered in the moderator's browser.
