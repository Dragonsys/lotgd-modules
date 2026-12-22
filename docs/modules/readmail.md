# Delete read mails and mark as read

`classic-lotgd/readmail.php` · **Category:** Mail · **Version:** 1.1 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds two buttons to the Ye Olde Mail inbox: one to mark the checked messages as read, and one to delete every message already read. Small convenience module, but the "mark as read" handler has an SQL injection hole.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting these two mail buttons.

## What it does
- **Mail form**: adds "Mark Checked As Seen" and "Delete All Read" submit buttons next to the core mail buttons.
- **Delete All Read**: deletes every message in the player's inbox with `seen=1`.
- **Mark Checked As Seen**: sets `seen=1` on the checked messages (`msg[]` form field). Pressing it with nothing checked shows a joke error message.
- Both actions clear the player's mail data cache and tell core the request was handled (`$args['done']=1`).

## Settings
None.

## Player preferences
None.

## Hooks
- `header-mail` – processes the two buttons.
- `mailform` – outputs the two buttons.

## Database & files
Uses the core `mail` table. No helper files.

## Notes
- **Security:** the checked message ids are POST data and are joined straight into `... AND messageid IN ($ids)` without casting to int, so a player can inject SQL with a crafted form post. Cast each id with `(int)` before use.
- The `header-mail` and `mailform` hooks and the `done` flag must exist in the mail page of the core you run (they were present in the Shinobi Legends core).
