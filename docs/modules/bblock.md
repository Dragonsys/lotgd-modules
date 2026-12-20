# Brendan Blocker

`classic-lotgd/bblock.php` · **Category:** Administrative · **Version:** 1.5 · **Author:** Christian Rutsch
**Requires:** None
**Source:** bblock0.zip from dragonprime-reborn.ca

## Summary
Blocks one specific troublemaker ("Brendan", by a hard-coded IP and ID list) and optionally permanently banned players from the login page, showing them a taunt and mailing the admin. The IP/ID check does not work, and the ban check may block everyone; not recommended.

## Resurrection compatibility
**Not planned for conversion.** It blocks one person by a hard-coded IP address.

## What it does
- On the login page (`index` hook) it compares the visitor's last IP and unique ID with the `brendan_ip` / `brendan_id` lists and redirects matches to a "Brendan, GET A LIFE!!!" page.
- If `permabans` is on, it counts rows in the `bans` table with the visitor's unique ID or exact IP and `banexpire = '0000-00-00 00:00'`, and redirects matches to a "You have been permanently banned" page.
- If `notify` is on, the module page sends a plain `mail()` to the game admin address every time it is shown.

## Settings
| Setting | Description | Default |
|---|---|---|
| brendan_ip | Brendan's IP addresses (semicolon-separated) | a list of 10 IPs |
| brendan_id | Brendan's IDs (semicolon-separated) | 2d81f1f8ce5646e48de29abcff7d1ce3 |
| notify | Email the server admin when Brendan/banned user visits | 1 |
| permabans | Also block permanently banned players | 1 |

## Player preferences
None.

## Hooks
- `index`: IP/ID and permanent-ban checks.

## Database & files
Reads the `bans` table. Sends mail with PHP `mail()`.

## Notes
- **The Brendan check never works:** it explodes the undefined `$ips`/`$ids` instead of `$ip`/`$id`, so the lists are always empty.
- The ban query uses `$session['user']['uniqueid']` and `lastip`. On the login page a visitor who is not logged in has these empty, and IP-only bans have an empty `uniqueid`, so with `permabans` on, any permanent IP ban probably sends every logged-out visitor to the "banned" page.
- The module page allows anonymous access (`allowanonymous`), so anyone can load `runmodule.php?module=bblock` repeatedly and send the admin an email each time.
- `define("ALLOW_ANONYMOUS")` inside the hook and run function is redundant.
