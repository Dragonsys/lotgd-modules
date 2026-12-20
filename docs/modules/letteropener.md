# Letter opener

`classic-lotgd/letteropener.php` · **Category:** Administrative · **Version:** 20070112 · **Author:** Sixf00t4
**Requires:** None
**Source:** letteropener.zip from dragonprime-reborn.ca

## Summary
A staff tool for reading players' private mail (Ye Olde Mail). Staff can search for a player and browse all mail to or from them, or see the latest messages server-wide. A notice can be shown at the bottom of the mail window so players know mail may be monitored.

## What it does
- "Letter opener" nav in the Grotto for users whose `letteraccess` pref is on. Installing sets it for the installing admin; grant others in their user prefs.
- **Search**: by login, name, acctid, email, last IP, unique ID or level. Each result links to "All messages to" and "All messages from" the player.
- **Message lists**: subject, other party and date; opening a message shows it with previous/next links and further to/from navs.
- **Show last N YOMs**: the `num` most recent player-to-player messages, with sender, recipient and body.
- **Mail window notice**: shows `msg` at the bottom of every mail popup.
- `outbox` switches the source table to `mailoutbox` (from Nightborn's outbox module).

## Settings
| Setting | Description | Default |
|---|---|---|
| num | How many latest YOMs to show at a time | 30 |
| outbox | Select messages from Nightborn's outbox table | 0 |
| msg | Text shown at the top of the YOM pages | `^NOTE: Staff may on occassion browse or monitor YOMs. |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| letteraccess | Permission to use Letter opener | 0 |

## Hooks
- `superuser` – Grotto nav for users with `letteraccess`.
- `footer-popup` – monitoring notice in the mail window.

## Database & files
Reads `mail` (or `mailoutbox`) and `accounts`.

## Notes
- Consider privacy rules and player expectations before enabling; the notice is the only disclosure.
- **Security:** the "last YOMs" page prints each message body with `rawoutput()`. Any player can send a mail containing HTML/JavaScript that runs in the browser of the staff member viewing that page (stored XSS against staff).
- The search term (POST `q`) is inserted into SQL unescaped (`WHERE login='$query' ...`). This is only reachable by staff with access.
- `$sort` is undefined; `ORDER BY '$order'` sorts by a constant string.
- `require_once("common.php")` inside the run function is redundant.
