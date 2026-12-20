# New Mail

`classic-lotgd/mail.php` · **Category:** Gameplay · **Version:** 0.0.2 · **Author:** Stephen Kise
**Requires:** Legend of the Blue Dragon core; see Notes
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
Replaces the Ye Olde Mail popup with threaded group conversations (invite and leave), contacts and a block list. Written for Legend of the Blue Dragon and needs its mail table and helpers; on stock 1.1.x it does not work. It also has several serious security holes, so do not enable it on a live server without rework.

## What it does
- **Mailbox link:** on every logged-in page it replaces a `{mail}` placeholder in the page header with a "Mailbox" popup link and an unread count.
- **Inbox** (`op=inbox`): one row per conversation (`originator` id) with subject, last sender and date; unseen conversations are highlighted. Clicking a row opens it.
- **View** (`op=view`): shows the conversation (paged by the `user_offset` pref), the list of participants, an editable subject and a reply box. Opening it marks the player's messages seen.
- **Compose** (`op=compose`): search for players by name/login (shows online players by default), click one, enter subject and message, send. Each new message starts a new conversation.
- **Add to Convo / Leave Convo** links in the mail header while viewing: invite another player (Post Master posts "A user was invited to this conversation.") or leave (Post Master posts that the player left).
- **Bios:** "Buddy User", "Block User"/"Unblock User" navs under a Contacts header. The contacts/block lists are stored but nothing else uses them yet.
- Message bodies are passed through `sanitizeHTML`; the `length` setting is not enforced anywhere.
- Install creates a "Post Master" account (login `postmaster`) used as sender for system notices; uninstall deletes it.
- CSS/JS: the code loads `modules/css/mail.css` and `modules/js/mail.js`. In this repo they are in `modules/mail/css/mail.css` and `modules/mail/js/mail.js`; copy them to `modules/css/` and `modules/js/` (or change the paths in `displayMailHeader()`).

## Settings
| Setting | Description | Default |
|---|---|---|
| length | How long should replies be? (not used) | 2048 |
| post_master | Acctid of the Post Master account (view only) | set on install |
| password | Password of the Post Master (view only) | set on install |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| contacts | Saved contacts (JSON) | [] |
| blocked | Blocked players (JSON) | [] |
| user_offset | How many messages to display per page | 10 |
| seen | Last-seen time per conversation (JSON) | {} |

## Hooks
- `everyfooter-loggedin` – mailbox link and unread count.
- `mailfunctions` – redirects `mail.php` to the module inbox and adds the Add/Leave links. Only registered through the Blue Dragon `install` key in getmoduleinfo.
- `bioinfo` – Buddy/Block navs. Same: only registered through the `install` key.

## Database & files
- Alters `mail.sent` to `DATETIME DEFAULT CURRENT_TIMESTAMP` and inserts the Post Master into `accounts`.
- Creates `mail_origins` (id, origin, acctid, invitor) for conversation membership.
- Expects a `mail.originator` column, which stock 1.1.x does not have.
- `modules/mail/css/mail.css`, `modules/mail/js/mail.js` (see above).

## Notes
- **Blue Dragon only:** `originator` column, `httpPostClean()`, `sanitizeHTML()`, `{mail}` template placeholder, and hooks registered through getmoduleinfo's `install` array. On stock 1.1.x only `everyfooter-loggedin` gets registered.
- **Security (serious):** the module sets `override_forced_nav` and `allowanonymous`, and `mail_run()` calls the function `"mail" . ucfirst(op)` for any `op`. Any logged-in player can call other functions whose name starts with `mail`, e.g. `op=_uninstall` runs `mail_uninstall()` and deletes the Post Master account.
- **Security:** `op=reply` has no membership check: a player can post into any conversation id and to any recipient id. Subject and message come from raw `httpallpost()`; the subject is inserted unescaped (SQL injection) and later printed unescaped in the view page (stored XSS).
- **Security:** `op=title` renames the subject of any conversation without a membership check and puts the POSTed `id` into SQL unquoted.
- `op=leave` re-addresses all mail the player ever received (every conversation) to the Post Master, not only the one being left.
- `implode(array_keys(...), ', ')` uses the reversed argument order removed in PHP 8; with an empty `seen` list the query also gets `NOT IN ()`, an SQL error.
- On reinstall when the Post Master already exists, `$password` is undefined. The Post Master row is inserted with only name, login and password set.
