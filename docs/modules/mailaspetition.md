# Mail as petition

`classic-lotgd/mailaspetition.php` · **Category:** Mail · **Version:** 1.1 · **Author:** Rohen von Falkenbruch
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Lets staff turn a player's in-game mail into a support petition, for players who mail an admin instead of using the petition system.

## What it does
- When a user with any superuser flag is reading a message, an "As Petition" link is added to the mail function bar.
- Clicking it copies the message into the `petitions` table as a new open petition, with the sender as author, the original send date, and a body containing the sender's name, email address and the message text (for system mail the name is "System").
- The sender gets a system mail saying their message was redirected as a petition, and the petition count cache is cleared.
- If `removeaftersend` is on, the original mail is deleted from the staff member's mailbox.

## Settings
| Setting | Description | Default |
|---|---|---|
| removeaftersend | Remove the redirected mail from the postbox | 0 |

## Player preferences
None.

## Hooks
- `mailfunctions` (priority INT_MAX) – adds the "As Petition" link and performs the conversion when `opmailaspet=peti` is in the URL.

## Database & files
Reads `mail` and `accounts`, inserts into `petitions`, optionally deletes from `mail`.

## Notes
- Only the link is limited to superusers; the conversion itself (`mail.php?opmailaspet=peti&id=N`) does not check superuser status. The mail page accepts any URL, so any player can turn mail they received into a petition filed under the sender's name, and the sender gets a "redirected as a petition" notice. It cannot reach other players' mail (the query is limited to the player's own inbox).
- The sender's name and email are put into the INSERT without escaping (the body is passed through `addslashes`), so a name with an apostrophe makes the insert fail.
- The "System" label contains a stray non-ASCII byte before `^` (an encoding-damaged backtick color code).
- Any superuser flag at all (not a specific petition permission) shows the link.
