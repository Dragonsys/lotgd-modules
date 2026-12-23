# Server Mail

`classic-lotgd/servermail.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Radioactivebloke
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
An admin tool for sending a system mail to groups of players (everyone, admins, non-admins, clanless, a clan, or one account), from System, yourself or any account id.

## Resurrection compatibility
**Not planned for conversion.** The game's own mail already covers sending to groups of players, so I'm leaving this bulk mailing tool out.

## What it does
- Only players whose `su_mail` pref is set (by an admin in the user editor) get **Actions > Server Mail** in the grotto.
- The form offers recipients: Everyone, Admins (superuser greater than a number), Non-admins, Clanless members, Members of a clan id, or a specific account id; a "send a copy to me" checkbox; sender System, Me, or Other (any account id); subject; and body (truncated to 4096 characters).
- On submit it echoes the parameters and loops over every account id from 1 to the highest id, sending `systemmail` to each that matches.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| su_mail | Can send server mail | 0 |

## Hooks
- `superuser`: grotto link for players with `su_mail`.

## Database & files
Reads `accounts`; writes mail via `systemmail`.

## Notes
- The "superuser is greater than" box is never read from the form: `$su_gt` is only set when the field is empty, so "Admins" always means superuser > 0.
- "Everyone" mails every id from 1 to the max, including ids of deleted accounts. The admin/non-admin/clan modes run one query per account id, which is slow on large servers.
- "From: Other" lets the sender impersonate any account. The run function does not check `su_mail` again; it counts on the grotto link being the only way in.
- Subject and body are fed through `translate_inline` and echoed into the form's HTML attributes/textarea unescaped.
- `require_once("common.php")` at the top of a module file is unusual and unnecessary.
