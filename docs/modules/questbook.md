# Quest Book

`classic-lotgd/questbook.php` · **Category:** Quest · **Version:** 1.0 · **Author:** XChrisX (Christian Rutsch)
**Requires:** questbasics 1.0 (XChrisX quest pack)
**Source:** questpack.zip from the Wayback Machine copy (captured 2007-02-06) of www.lotgd.de/downloads/questpack.zip

## Summary
Part of the XChrisX quest pack. It gives each player a "Questbook" page that lists the quest they are on, step by step, and the quests they have finished. Other players can read a player's finished quests from that player's bio. It only shows what the quest modules wrote into the `quests` and `questlog` tables, so it needs [questbasics](questbasics.md).

## Resurrection compatibility
**Not started.** Needs `questbasics` first, which is replaced by [Quest Hall](questhall.md) (`questhall`) (a conversion would switch it to Quest Hall), then a rewrite: its SQL is built from plain strings and it uses PHP 8-fatal syntax.

## What it does
- **Preferences page:** the `footer-prefs` hook adds a "Quests" nav heading with a "Questbook" link for the player's own book.
- **Bio page:** the `bioinfo` hook adds a "Questbook" link for the player being looked at, only when that player's `questscompleted` pref is above 0.
- **Own book** (the link's `user` is the viewing player's account id): titled "The Questbook". It shows the title of the quest in progress (the `quests` row with station 0), then every station that quest has logged, newest first; the first (current) station is plain, the older ones are struck through. Below that come the player's finished quests.
- **Another player's book:** titled "The Questbook of <login>". It shows only the finished quests.
- **Finished quests:** every `questlog` row with a negative station for that player, newest first: the quest's title, then the text of the ending station. Both completed (−1) and failed (−2) quests appear.
- **Return link:** the page adds a "Return whence you came" nav from the `return` value in the link (see Notes).

## Settings
None.

## Player preferences
None (reads `questinprogressname` and `questscompleted` from `questbasics`).

## Hooks
- `footer-prefs`: "Quests" heading and "Questbook" link.
- `bioinfo`: "Questbook" link on bios of players who completed a quest.

## Database & files
No tables of its own. Reads `quests` and `questlog` (unprefixed tables from `questbasics`).

## Notes
- **Security (SQL):** `user` from the URL is put into the `questlog` queries unquoted (`WHERE userid = $userid`), and the quest name and station numbers read back from the tables go into later queries unescaped. In the own-book branch the code first checks `$session[user][acctid] == $userid` with a loose comparison, which on PHP before 8 lets `5 OR 1=1` pass for account 5; the other-player branch has no check at all. The module does not turn off the nav check, so a player cannot change the link's `user` value in normal play; under that rule it is not listed as exploitable in [SECURITY.md](../SECURITY.md).
- **Privacy:** any player can open the Questbook link for any account id that has completed a quest; the finished-quest list is not restricted.
- **Bug (return link):** the `footer-prefs` link adds `return=<REQUEST_URI>` without URL-encoding it (the bio link encodes it), so any `&` in the current address starts a new parameter and the return target loses everything after it. `questbook_run()` then keeps only the part after the last `/`; when there is no `/`, `strrpos()` returns false and `substr($return, 1)` cuts off the first character of the target.
- **Bug (after a failed quest):** the own-book branch uses the `questinprogressname` pref without checking `questinprogress`. `end_quest_failure()` in `lib/quests.php` does not clear that pref, so a failed quest keeps showing as the current one.
- A player with no quest in progress gets an empty title line above the finished list.
- Quest descriptions go through `output()` as the format text, so a `%` in a quest description would break the line.
- PHP 8: `$session[user][acctid]`, `$args[acctid]`, `$args[login]` and `$row[questdescription]` are unquoted constants and stop the page with an error; `global $REQUEST_URI` is declared and not used.
