# Friend List

`classic-lotgd/friendlist.php` · **Category:** Mail · **Version:** 2.2 · **Author:** CortalUX
**Requires:** None
**Source:** friendlist.zip from dragonprime-reborn.ca

## Summary
Adds a friend list and ignore list to the Ye Olde Mail popup. Friends see each other's online status and location; ignoring a player blocks their mail. The code has several SQL injection holes and lets players change other players' lists.

## Resurrection compatibility
**Not planned for conversion.** Would need a full rewrite: it turns the navigation check off and puts URL and form values straight into SQL (see SECURITY.md), and uses inline script and style.

**Works on Resurrection v1.1.0, with one part lost.** Ignore list can no longer block mail: core sends mail before the module's hook runs. Details: The block runs in `header-popup` on mail.php?op=send and dies before the send (friendlist.php:73-97). Resurrection sends mail at mail.php:20-22, before `popup_header()` (mail.php:52, which fires `header-popup` at lib/pageparts.php:468), and no hook fires in the send path (lib/mail/*.php, lib/player_mail.php). Friend list, online status and stats work. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- **Mail popup**: a "Friend List" link appears at the top of every mail page. The module pages (also popups) have links for Friend List, Friend Search and back to mail.
- **Friend Search**: type part of a name (fuzzy `LIKE` match on the letters). Results show Request, Ignore or Unignore links depending on the relationship.
- **Requests**: sending a request mails the target a system message and adds you to their `request` list. They can Accept (both players are added to each other's `friends`), Deny or Ignore it.
- **Friend List page**: tables for Friends (name links to write mail, logged-in yes/no, location, alive), Friend Requests, Players who ignored you, and Players you ignored, each with Remove / Ignore / Unignore links. Each action sends a system mail to the other player. Stale ids (deleted or locked accounts) are pruned when the list is viewed.
- **Ignoring**: when a non-admin sends mail (`mail.php?op=send`) to someone who has ignored them, the send is blocked with a "has ignored you" page. Players with the `SU_GIVES_YOM_WARNING` flag bypass this.
- **Character stats**: if enabled, a "Friend Count" line and optionally a list of online friends (login or full name, linked to mail or bio per `linkType`) under a stat heading the player picks.
- **FAQ**: adds an entry to the FAQ table of contents.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowStat | Allow users to see the amount of online friends they have | Yes |
| showType | Allow users to see the names of their online friends in their charstats | Yes |
| allowType | Can users see names or just logins (0 = login only, 1 = names as well) | 0 |
| linkType | What clicking a name in the stats list does (0 nothing, 1 send mail, 2 link to bio on some pages) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| friends | Pipe-separated account ids of friends | (empty) |
| ignored | Ids of players who have ignored this user | (empty) |
| iveignored | Ids this user has ignored | (empty) |
| request | Ids with pending friend requests to this user | (empty) |
| check_show | Show anything in character stats | Yes |
| check_login | Show friends' logins under stats | No |
| check_names | Show friends' names (0 no, 1 short name, 2 full name) | 1 |
| check_head | Stat heading to use (Vital Info, Personal Info, Extra Info, Friends) | Friends |

## Hooks
- `checkuserpref`: hides the user-editable prefs that the admin settings have disabled.
- `faq-toc`: adds the Friend List FAQ link.
- `header-popup`: adds the Friend List link on mail pages and blocks sending mail to someone who ignored you.
- `charstats`: friend count and online friend list.

## Database & files
No tables; everything lives in module prefs. Page functions are in `modules/lib/friendlist_func.php`. Readme in `modules/friendlist/friendlist/readme.txt` (install is just copy and activate).

## Notes
- **Security:** the module sets `override_forced_nav`, so any logged-in player can request any `runmodule.php?module=friendlist&op=...&ac=...` URL directly. `ac` is inserted unquoted into SQL (`WHERE acctid=$ac`) in accept, deny, ignore, unignore and request: SQL injection.
- **Security:** because of the same override, a player can call `op=request` or `op=ignore` for any account id (spamming system mail, or adding themselves to anyone's ignored list), and `op=deny&ac=N` removes N from the caller's list and the caller from N's list without any check.
- **Security:** the search box (`httppost('n')`) and the mail recipient (`httppost('to')` in the header hook) go into SQL unescaped: SQL injection on PHP 5.4+.
- `friendlist_deny()` appends `$ac` to `$friends` before testing `in_array`, so it always reports "removed" rather than "denied".
- `friendlist_unignore()` leaves `$info` undefined if the id was not in the ignore list.
- The charstats hook runs one query per friend on every page load.
