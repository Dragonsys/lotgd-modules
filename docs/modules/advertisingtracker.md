# Advertising Tracker (inGame)

`classic-lotgd/advertisingtracker.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** Module Packs__modules_all.zip from dragonprime-reborn.ca

## Summary
A moderation tool for finding players who advertise other sites in commentary or mail, searching comments and mail, and wiping an abuser's account while archiving their mail and account data.

## What it does
- Grotto link "Advertising Tracker" for Edit Comments users. The tool's own menu needs Edit Users; wipe and mail search need megauser.
- **Commentary tracker:** last 50 comments containing `http://`, `www.` or `.com`.
- **Mail tracker:** last 200 mails containing those strings, optionally limited to short mails (<50 … <250 chars) or a keyword (lotgd, logd, freehostia, serverheaven.net). Mail to or from the account IDs in `who` is excluded.
- **Search comments by user/string** and **search mail by user** (optionally the `outbox` module's table), with `%` wildcards and a result limit.
- **Wipe One Off:** search by name/login, confirm (shows up to 200 of the user's mails), then move all their mail to `abusemail`, copy their account row to `abuseuser`, run `char_cleanup` and delete the account.

## Settings
| Setting | Description | Default |
|---|---|---|
| who | Comma-separated admin account IDs to exclude (private mail) | 1,7 |

## Player preferences
None.

## Hooks
- `superuser`: grotto link.

## Database & files
- Creates `abusemail` (a copy of the 1.1.0/1.1.1 `mail` layout) and `abuseuser` (selected `accounts` fields, including the password hash, email, IP and unique ID) with `synctable`. Uninstall does not drop them.
- The install comment warns that the table layout fits 1.1.0/1.1.1 only. The `INSERT … SELECT *` from `mail` fails if the column layouts differ.

## Notes
- The "string" comment and mail searches use an undefined `$search` variable, so they never match.
- The `search` case has no `break` and falls through into the mail search form.
- After a wipe the message prints the name from the wrong variable, so it is blank.
- Mail bodies stored as arrays are printed with `sprintf($array)`, which is wrong and a TypeError on PHP 8.
- All search input (POST) goes into SQL unescaped, including the `LIMIT` value. Only staff can reach it.
- The run page checks no flags of its own; access depends on which navs are shown.
