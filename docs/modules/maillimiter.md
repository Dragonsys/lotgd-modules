# Maillimiter

`classic-lotgd/maillimiter.php` · **Category:** Mail · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Caps the number of messages a player's mailbox can hold. Mail to a full inbox is refused, and the owner is warned when the inbox is nearly or completely full.

## Resurrection compatibility
**Not planned for conversion.** The core already has an inbox limit and mail expiry.

## What it does
- **Sending** (`mail.php?op=send`): counts all mail (read and unread) of the recipient, looked up by the posted login name. If the count is at or above `maxmails` (default 200), the sender sees "This user cannot receive any more mail…" with a link back to the inbox, and the page ends, so the mail is not sent. Superusers bypass the limit when `su_sent` is on (default) and are told their mail went through anyway.
- **Inbox view** (no `op`): if the player's own mail count reaches 90% of the limit, a warning shows how many more mails can arrive; at or over the limit, it says how many must be deleted first.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxmails | Maximum amount of mails you can have (read+unread) | 200 |
| su_sent | Is a superuser excluded from that limit when trying to send mail to somebody? | Yes |

## Player preferences
None.

## Hooks
- `mailfunctions` (priority 50): limit check on send, warning on the inbox view.

## Database & files
Reads the core `mail` and `accounts` tables.

## Notes
- **Security:** the POSTed recipient `to` is put into SQL unescaped (`WHERE a.login='$to'`), so it is SQL-injectable on PHP 5.4+ (no magic quotes).
- It relies on the `mailfunctions` hook running before the send is processed, which matches Shinobi Legends' mail.php. On other cores the check may run too late to stop a send.
- `override_forced_nav` is set even though `run()` is empty; it has no practical effect.
- Uses `popup_footer()` to abort the send, so the mail page must be a popup.
