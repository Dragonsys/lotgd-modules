# Data Privacy Module and Downloader

`classic-lotgd/gdpr.php` · **Category:** Data Privacy · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A GDPR helper: players can read what personal data the server stores, download a text file of their data, and mark their character as "never restore" before deleting it. Built for Shinobi Legends' database; the export queries tables that a stock install does not have.

## What it does
- "GDPR" links in the village (and on the `footer-creationaddon` hook): "Get Personal Data" and "Never Restore My Char".
- **Info page:** lists the stored data (e-mail, cookies, mails, chats, bio) and explains deletion.
- **Grab personal data:** builds a text file `shinobilegends_data.txt` and sends it as a download: name, login, e-mail; the player's petitions (date, IP, id, text); mails to and from the player (from `mailoutbox`); all of the player's commentary grouped by section; and debug log entries (`debuglog` and `debuglog_archive`) where the player is the actor.
- **Never Restore My Char:** after a warning, "Yes, I am sure" inserts the account id and date into `accounts_never_restore` and shows the core "Delete Character" button (`prefs.php?op=suicide`).
- On install it prints MySQL stored procedures (`clean_helper_exists`, `clean_privacy_forgotten`) for the admin to adapt and run by hand. As printed they only SELECT matching rows; they do not delete anything.

## Settings
| Setting | Description | Default |
|---|---|---|
| servername | Server name used in the export headers | https://shinobilegends.com |

## Player preferences
None.

## Hooks
- `village`: GDPR links.
- `footer-creationaddon`: same links (a Shinobi Legends hook, not core).

## Database & files
- Creates table `accounts_never_restore` (accountid, date).
- Export reads `accounts`, `petitions`, `mailoutbox`, `commentary`, `debuglog`, `debuglog_archive`. `mailoutbox` and `debuglog_archive` are Shinobi Legends tables; on a stock install those queries fail and the normal `mail` table is not exported.

## Notes
- `override_forced_nav` is set (and the file defines `OVERRIDE_FORCED_NAV`, which has no effect because core defines it first). All ops act only on the logged-in player's own account, so this is not exploitable.
- The never-restore table is only a marker for the admin's own backup cleanup; nothing in the game reads it.
- The mail query is a UNION of the same SELECT twice; the debug-log header line is repeated before every entry.
- The table default date `1970-00-00` is invalid under MySQL strict mode.
