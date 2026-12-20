# Outbox

`classic-lotgd/outbox.php` · **Category:** Mail · **Version:** 1.01 · **Author:** Oliver Brendel (based on mail.php)
**Requires:** None
**Source:** outbox.zip from dragonprime-reborn.ca

## Summary
Adds an "Outbox" tab to Ye Olde Poste Office so players can see mail they have sent and, optionally, unsend it. Because it disables forced navigation and builds SQL from unescaped request values, it has serious SQL injection holes; do not run it unpatched.

## What it does
- **Mail window**: an "Outbox" link next to the normal mail functions.
- **Virtual outbox** (default): lists messages in the normal `mail` table where the player is the sender, with read/unread status. Messages deleted by the recipient disappear.
- **Real outbox** (`realoutbox` on): every mail the player sends is also copied into a separate `mailoutbox` table; reading a mail marks the matching outbox copy as seen.
- Read a sent message (with previous/next), delete it, or check several and "Delete Checked".
- If `allowdelete` is on and the virtual outbox is used, deleting a sent message removes it from the recipient's inbox (an "unsend").
- On the first new day of each game day, `mailoutbox` entries older than the core `oldmail` days are purged.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowdelete | Allow users to delete sent mails | 1 |
| realoutbox | Use a separate outbox table | 0 |

## Player preferences
None.

## Hooks
- `mailfunctions`: adds the Outbox link; in real-outbox mode copies outgoing mail and marks read mail as seen.
- `newday-runonce`: purges old outbox rows.

## Database & files
Creates table `mailoutbox` (messageid, msgfrom, msgto, subject, body, sent, seen; MyISAM); dropped on uninstall. Uses `mail` and `accounts`. Expects core images `images/uscroll.GIF`, `lscroll.GIF`, `newscroll.GIF`, `oldscroll.GIF`.

## Notes
- **Security - SQL injection:** the module sets `override_forced_nav` and defines `OVERRIDE_FORCED_NAV` at file load, so `runmodule.php?module=outbox` accepts any query string. `id` is inserted unescaped into `DELETE ... WHERE msgfrom='me' AND messageid='$id'` (op `delown`) and into `SELECT ... messageid="$id"` (op `readown`). A crafted `id` (e.g. `' OR '1'='1`) deletes every row of the `mail` table, and a UNION in `readown` can read other players' mail.
- The `process` op joins POST `msg[]` values unescaped into `IN (...)`.
- In real-outbox mode the hook puts POST `to` and `subject` unescaped into SQL (`login='$to'`, the INSERT), and uses GET `id` unescaped on mail.php's `op=read`.
- The second inbox-limit check repeats the first condition, so "won't be saved in your outbox" never triggers.
- `sent` defaults to `0000-00-00 00:00:00`, which strict MySQL modes reject at table creation.
