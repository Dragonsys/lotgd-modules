# Mail Archiver

`classic-lotgd/mailarchiver.php` · **Category:** Mail · **Version:** 0.1 · **Author:** dying
**Requires:** None (needs the core `mailfunctions` hook, core 1.0.3+)
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
Adds an "Archive" link to the mail popup that lets a player download all of their in-game mail as a single mbox (mboxrd) text file readable by desktop mail clients.

## Resurrection compatibility
**Not planned for conversion.** I chose not to convert the mbox export.

## What it does
- An "Archive" button appears in the mail window's function bar.
- The archive page shows the mail bar again and, if the player has any mail, a "Mail Archive File" link (opens in a new window) plus a short explanation of the mbox format.
- The file contains every message addressed to the player, oldest first, each with an mbox `From` line (using the server name), `Date`, `From`, `To` and `Subject` headers and the body. System mail subjects and bodies are translated as the mail page would. Color codes are stripped, `` `n `` becomes a newline, `` `w `` is replaced by the player's weapon name, and body lines starting with `From ` are quoted with `>`.
- The setting chooses whether the file is served as `text/plain` (viewable in the browser) or `application/mbox` (usually prompts a download).

## Settings
| Setting | Description | Default |
|---|---|---|
| header | Content type: 0 = text/plain, 1 = application/mbox | 0 |

## Player preferences
None.

## Hooks
- `mailfunctions` – adds the "Archive" link to the mail bar.

## Database & files
Reads the core `mail` and `accounts` tables. Links to Wikipedia and qmail.org pages about mbox.

## Notes
- Sets `override_forced_nav`, which is needed because it runs inside the mail popup. All queries use the session's own account id, so this does not expose other players' mail.
- It runs one query per message (an id list first, then each message), which is slow for large mailboxes.
- The archive is written with `echo` and `die()`, bypassing the normal page footer.
