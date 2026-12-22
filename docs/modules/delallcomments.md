# Delete All Comments

`classic-lotgd/delallcomments.php` · **Category:** Administrative · **Version:** 0.01 · **Author:** Derek0
**Requires:** None
**Source:** delallcomments.zip from dragonprime-reborn.ca

## Summary
Adds a "Delete All" link to the commentary moderation page that wipes every chat line in the game in one click.

## Resurrection compatibility
**Not planned for conversion.** Its single link erases all chat history with no confirmation and no permission check of its own, so I'm leaving it out.

## What it does
- On the moderation page (`moderate.php`), an "Other → Delete All" link appears.
- Clicking it immediately runs `DELETE FROM commentary` (all sections, all time) and shows "All comments have been deleted!". There is no confirmation step and no undo.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-moderate` – adds the Delete All link.

## Database & files
Deletes all rows from the core `commentary` table.

## Notes
- No confirmation and no permission check inside the run function; it relies on the link only appearing to people who can open the moderation page. Any moderator (not just the server owner) can erase all chat history with one misclick.
