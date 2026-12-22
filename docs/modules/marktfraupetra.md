# Marktfrau Petra

`classic-lotgd/MarktfrauPetra.php` · **Category:** NPCs · **Version:** 1.0 · **Author:** Simon A. Scherr, inspired by Lonny Luberts's Violet NPC
**Requires:** None (reads data from `lonnycastle`, `jobs`, `weather`, `whoshere` if present)
**Source:** Marktfraupetra.rar from dragonprime-reborn.ca

## Summary
A chatter NPC ("market woman Petra") based on Lonny Luberts's Violet NPC: a real account that appears online in one village and now and then posts a random line into the village commentary. Purely cosmetic, but install is fiddly and the code has several bugs.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- On install the admin is asked for a password; the module then creates a character account `MarktfrauPetra` (name "`Marktfrau Petra`", level 15, attack/defense 1000, 1000 HP) and stores its acctid in `npcid`. If `whoshere` is active it sets her location pref.
- On every village page load:
  - at most every 5 minutes, her account is kept "online" in `npcloc` (laston/lasthit pushed 5 minutes ahead, alive, 1000 HP) and all mail sent to her is deleted;
  - if the player is in `npcloc`, with a chance of 20 in `howmuch` (1500–3000), she posts one of 80 lines into the village commentary as herself. Lines include the custom comments, gossip about a random player's alignment (`lonnycastle` pref `evil`), job (`jobs` pref `job`) or charm, the weather, greetings, and many insults aimed at the player who triggered it.
- Uninstall deletes her account.

## Settings
| Setting | Description | Default |
|---|---|---|
| npcloc | Village where Petra hangs out | default village |
| howmuch | How much Petra talks (1500 a lot, 2000, 2500, 3000 seldom) | (none) |
| comment1 | Custom commentary 1 | A Marktfrau's Work is never done. |
| comment2 | Custom commentary 2 | Come over to the Inn... I will get you a refreshment. |
| comment3 | Custom commentary 3 | So many warriors - so little time. |
| npcid | NPC user id | (set on install) |
| sex | NPC sex (1 female, 0 male) | (none) |
| name | NPC name | `%Marktfrau `5Petra |

Also stores a hidden `lastupdate` timestamp.

## Player preferences
None.

## Hooks
- `village` – keeps the NPC online and occasionally posts commentary.

## Database & files
- Inserts one row into `accounts`; updates it; deletes her rows in `mail`; inserts into `commentary`.
- `modules/MarktfrauPetra/lib.php` – the update and commentary functions.
- `modules/MarktfrauPetra/Marktfraupetra_lib.php` – an older copy of lib.php with a broken comment table (entries 71–80 replaced); not used.
- `modules/MarktfrauPetra/Readme.txt` – says to set the NPC password during install before activating.

## Notes
- The hook requires `modules/marktfraupetra/lib.php` (lower case) while the folder is `MarktfrauPetra`; on a case-sensitive (Linux) server every village page fails.
- The commentary INSERT wraps the line in double quotes without escaping; the line can contain the triggering player's name and weapon name (comment 40), so a player-chosen name or weapon with `"` breaks the query and can inject SQL.
- `howmuch` has no default, so until it is saved `e_rand(1, '')` makes her post on nearly every village load.
- Comment variables are mixed up: `comment3` overwrites `$custom1`, `$custom2`/`$custom3` are never set, and `$comm11` does not exist, so several picks post an empty line.
- The install password is typed into a plain text field and stored as `md5(md5())`. The `sex` and `name` settings are not used when the account is created (hard-coded).
- Uninstall deletes `acctid = npcid`; if `npcid` is wrong it deletes a different account.
