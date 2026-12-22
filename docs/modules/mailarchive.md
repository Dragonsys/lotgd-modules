# Mailarchive

`classic-lotgd/mailarchive.php` · **Category:** Mail · **Version:** 1.01 · **Author:** Oliver Brendel
**Requires:** None (uses Shinobi Legends' mail hooks)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Gives each player a personal mail archive with seven nameable categories. Archived messages are moved into a separate table, so they are safe from normal mail expiry.

## Resurrection compatibility
**Not planned for conversion.** I left the personal mail archive out.

## What it does
- **Mailbox**: a "Move Checked To Archive" button moves checked messages from the inbox into the archive, up to `archivesize` messages in total (default 200). They are copied into `mailarchive` with category 1 and deleted from the inbox.
- **"Mail Archive" tab** (popup, `runmodule.php?module=mailarchive`): lists archived messages grouped by category. The player can:
  - read a message, with Previous/Next links;
  - move a message to category 1–7 by clicking a number, or move all checked messages to a chosen category;
  - delete the checked messages;
  - check all, check by sender name, or check a whole category, using JavaScript helpers.
- Category names come from the player's preferences (`user_category0`–`6`).
- The archive page also fires `header-mailarchive` and `mailform-archive`, so mail_download can export archived mail.

## Settings
| Setting | Description | Default |
|---|---|---|
| archivesize | Allow users to archive received mails until what count | 200 |
| store | Only used when deleted (view only) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_category0 … user_category6 | Name of Category 1 … 7 | Category 1 … Category 7 |

## Hooks
- `mailfunctions`: adds the "Mail Archive" tab.
- `mailform`: adds the "Move Checked To Archive" button (Shinobi Legends core hook).
- `header-mail`: processes the move-to-archive request.
- `delete_character`: meant to save the deleted player's archive (does nothing useful, see Notes).

## Database & files
- Creates table `mailarchive` (messageid, msgfrom, msgto, subject, body, sent, category, seen), which is dropped on uninstall.
- Uses `images/uscroll.GIF` and `images/lscroll.GIF` from core.

## Notes
- **Security:** the module sets `override_forced_nav`, so its query string is attacker-controlled. The `id` used by `op=readown` and `subop=delown` goes into SQL unescaped (inside double or single quotes), which is SQL injection via GET.
- **Security:** the POSTed `msg[]` arrays are joined into `IN (...)` clauses unescaped, both in the move-to-archive step (`header-mail`) and in the archive's move/delete processing, which is SQL injection via POST. The move-to-archive `INSERT … SELECT` also has no `msgto` check, so other players' messages can be copied into the archive table, though they keep their original recipient.
- `subop=move` casts the values to int but has no `msgto` check, so any player can re-categorise any archived message by id.
- `delete_character` builds an unused `$save` string from undefined variables and stores an undefined `$store`, so archived mail of deleted characters is simply left behind.
- The Delete link on the read page depends on an undefined `$allowdelete` and never shows. Its nav also uses `subop` while the link uses `op`.
- The `mailform-archive` hook output (for example mail_download's button) is printed inside the `<select>` element.
