# Delete Commentary

`classic-lotgd/commentdelete.php` · **Category:** Lodge · **Version:** 1.2 · **Author:** Seekey based on an idea by Feyaria
**Requires:** None
**Source:** commentdelete0.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge item: players spend donation points on "magic ink" to delete their own most recent comment anywhere in the game.

## What it does
- **Lodge**: "Magic Ink (`cost` points)" (default 5); also listed on the points description page.
- On confirm, if the player has enough unspent points and has any comment, their latest comment (by post date, in any section) is copied into `moderatedcomments` (with the player as "moderator") and deleted, and the points are spent. Otherwise they are told there is nothing to delete or that they lack points.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Points per purchase | 5 |

## Player preferences
None.

## Hooks
- `lodge`: purchase nav.
- `pointsdesc`: points description line.

## Database & files
Reads/deletes `commentary`, inserts into `moderatedcomments`.

## Notes
- It always deletes the newest comment the player has made, with no choice of which one and no age limit.
- Deleted comments still appear in the moderation log, so staff can see what was removed.
