# Staff YOM Blcok

`classic-lotgd/staffyomblock.php` · **Category:** Mail · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Stops ordinary players from sending in-game mail (Ye Olde Mail) to chosen staff accounts; they are told to use a petition instead. Staff can still mail them.

## What it does
- When someone sends a mail, the module looks up the recipient login. If that account id is in the `staff` setting and the sender is not staff, sending is stopped and the sender sees "You cannot mail to <name> directly, please use the petition if you have a game problem." with a link back to the mailbox.
- "Staff" means any superuser flag, as long as the account does not have the "never expire" or "give grotto" flags.

## Settings
| Setting | Description | Default |
|---|---|---|
| staff | Comma-separated account ids that will not receive any mail from non-admin users | 7 |

## Player preferences
None.

## Hooks
- `mailfunctions` – on `op=send`, checks the recipient and blocks the send for non-staff senders.

## Database & files
Reads `accounts` (recipient lookup by login). No files.

## Notes
- Sets `override_forced_nav`, but its run function does nothing, so this has no effect.
- The recipient login from the POST field is escaped with `addslashes()` before use in SQL.
- It relies on `mailfunctions` being called on the send request (true for 1.1.x `mail.php`); it ends the request with `popup_footer()`.
- The default setting (7) is a Shinobi Legends account id; change it for your server.
