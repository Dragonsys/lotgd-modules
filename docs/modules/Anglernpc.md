# Anglernpc

`classic-lotgd/Anglernpc.php` · **Category:** Der kleine Angler · **Version:** 1.0 · **Author:** Simon A. Scherr inspiered by Lonny Luberts's Violet NPC
**Requires:** None (reads prefs of `lonnycastle` and `jobs` if present)
**Source:** NB-Core/modules, _old_dragonprime_snapshot (Der kleine Angler.rar)

## Summary
A fake "player" NPC, Der kleine Angler ("the little angler"), who is kept permanently online and randomly posts rude or teasing comments in the village chat, often insulting the player who is viewing the page. Part of the German "Der kleine Angler" set (with duell, news and a stones event) and adapted from Lonny Luberts' Violet NPC.

## Resurrection compatibility
**Not planned for conversion.** A German insult NPC that always shows as online.

## What it does
- **Install**: creates a real account in `accounts` with login "Der kleine Angler" (level 15, 1000 attack/defense/HP, 10 gems). The first install attempt shows a form asking for the NPC account's password; submitting it re-runs the install, inserts the account and stores its id in `npcid`. If the account already exists, no form is shown. If the `whoshere` module is active, the NPC's location pref is set to the village.
- **Every village page view** (any player, any village):
  - at most every 5 minutes, the NPC account is updated: `laston`/`lasthit` set 5 minutes ahead, alive, `loggedin=1`, HP 1000, location `npcloc`, and all mail sent to the NPC is deleted. So the NPC always shows as online.
  - if the viewer is in `npcloc`, with chance 20 in `howmuch` (1500–3000) a random line out of 80 is posted to that village's commentary as the NPC: greetings, insults naming the viewer ("Hi stupid <name>", jokes about their weapon), gossip about a random player's lonnycastle alignment, job (`jobs` module) or charm, and the custom comment settings.
- **Uninstall**: deletes the NPC account (`acctid = npcid`).
- Readme (`modules/Anglernpc/Readme.txt`): copy all files to the modules folder, install, and set the NPC password before activating.

## Settings
| Setting | Description | Default |
|---|---|---|
| npcloc | Where does Der kleine Angler Hang Out? | game's village name |
| howmuch | How much does Der kleine Angler say? (1500 A Lot, 2000 Quite a Bit, 2500 Less, 3000 Seldom) | none |
| comment1 | Custom commentary 1 | Muahahaha. |
| comment2 | Custom commentary 2 | Stupid guys. |
| comment3 | Custom commentary 3 | Hey who is this stupid person with the black hair. |
| npcid | NPC User id (set by install) | none |
| sex | NPC Sex (unused) | none |
| name | NPC Name (unused) | `%Der kleine `5Angler |

Hidden setting `lastupdate` holds the next refresh time.

## Player preferences
None.

## Hooks
- `village`: refreshes the NPC account and possibly posts a comment.

## Database & files
- Inserts/updates/deletes a row in `accounts`; deletes from `mail`; inserts into `commentary`; reads `module_userprefs` (`lonnycastle`/`evil`, `jobs`/`job`).
- `modules/Angler/npclib.php`: `AnglerNPC_update()` and `AnglerNPC_comment()` (the comment list).
- `modules/Anglernpc/Readme.txt`: install notes for the whole set.
- `modules/Anglernpc/stones.php`: the set's own "Stones" village event (Der kleine Angler throws stones at the player: HP × 0.75, turns halved, small XP bonus). It is not loaded from here; the repo's `modules/stones.php` is a different module (Aris Stones). That copy also sets the player's title to an undefined `$title`, which would blank the player's title.

## Notes
- **The file starts with `tr<?php`**: the two characters "tr" are sent as output whenever the module file is loaded, before headers, which can break pages or produce "headers already sent" warnings.
- Comment SQL is built by string concatenation with the viewer's name and weapon inside a double-quoted value, unescaped. A name or weapon containing `"` breaks the query and is an SQL injection point if players can set custom weapon names.
- Comment bugs: `$custom1` is assigned three times and `$custom2`/`$custom3` never, so comment1 and comment2 are never used and two of the three custom slots post empty comments; `$comm11` is undefined (another empty comment); the charm gossip has no wording for charm 20–29 or below 0.
- `howmuch` has no default; until it is set the random check effectively always passes and the NPC posts on most village views.
- The `sex` and `name` settings are ignored; the insert hard-codes sex 1 and the name `` `@Der kleine `2Angler ``.
- The install form posts the plain password back to `modules.php`; it is stored as `md5(md5(password))`.
- The NPC account looks like a normal, permanently-online player and receives no mail; the insults name real players in public chat, which some servers will find unacceptable.
