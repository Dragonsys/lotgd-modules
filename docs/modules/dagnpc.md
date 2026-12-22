# NPC Characters - Dag

`classic-lotgd/dagnpc.php` · **Category:** NPCs · **Version:** 2.1 · **Author:** Lonny Luberts
**Requires:** None
**Source:** dagnpc.zip from dragonprime-reborn.ca

## Summary
Creates a real player account for "Dag Durnik" that always appears online in a chosen village and randomly posts lines in the village chat, many of them insults aimed at the player who triggered them by name. A novelty NPC; it uses removed `mysql_*` functions.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- **Install:** on first install the module shows a form asking for a password, then inserts an account with login `dagnpc` (name `3Dag `#Durnik, level 15, 1000 attack/defence/HP, 10 gems, title Dag, Switch Blade / Body Guards, Human) and stores its id in `npcid`. If `whoshere` is active it sets Dag's location pref there.
- **Every village page view:** at most every 5 minutes it updates Dag's account to be alive, logged in, located in `npcloc`, with 1000 HP and `laston` set 5 minutes ahead, and deletes all mail sent to Dag.
- **Chatter:** in `npcloc`, with a chance of 20 in `howmuch` per village page view, Dag posts one of 51 lines into the village commentary: the three custom comments, greetings, emotes, and insults naming the current player (e.g. "slaps <player>", "<player> ... really is an idiot"). Three lines post to the daily news instead ("X has fallen and can't get up").
- **Uninstall:** deletes Dag's account.
- Readme (`modules/dagnpc/dagnpc/readme.txt`): put `dagnpc.php` in `modules/` and the matching `lib/dagnpc.php` in `modules/lib/`. In this repo the lib file is already at `modules/lib/dagnpc.php`.

## Settings
| Setting | Description | Default |
|---|---|---|
| npcloc | Where Dag hangs out | villagename |
| howmuch | How much Dag says (1 in N/20 per page view: 1500 A Lot … 4000 Very Seldom) | (none set) |
| comment1 | Custom commentary 1 | Come to me to place a bounty on someone. |
| comment2 | Custom commentary 2 | Don't mess with me. |
| comment3 | Custom commentary 3 | So many bounties - so little time. |
| npcid | NPC user id (set by install) | (none) |
| sex | NPC sex | (none) |
| name | NPC name | `3Dag `#Durnik |

Hidden setting `lastupdate` stores the next update time.

## Player preferences
None.

## Hooks
- `village` – periodic account refresh and random chatter.

## Database & files
- Inserts, updates and deletes a row in `accounts`; deletes rows from `mail`; inserts into `commentary`; adds news.
- Helper `modules/lib/dagnpc.php` (`dagnpc_update`, `dagnpc_comment`). Archive copy and readme in `modules/dagnpc/dagnpc/`.

## Notes
- Uses `mysql_query()` throughout (removed in PHP 7), so it does not run on modern PHP.
- `howmuch` and `sex` have no defaults; until the settings page is saved, `howmuch` is empty, so the chance check is effectively always true and Dag may post on nearly every village page view.
- Commentary is inserted with a hand-built SQL string: the player's name and weapon are placed inside a double-quoted literal without escaping, so a weapon or name containing `"` breaks the query (and is a potential injection point if any module lets players name their weapon freely).
- Dag is a real, loginable account with the install password; choose a strong one. The install form reads `$_POST['pw']` directly.
- Many lines are insults addressed at real players, which some communities may not want.
