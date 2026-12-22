# NPC Characters - Seth

`classic-lotgd/sethnpc.php` · **Category:** NPCs · **Version:** 2.0 · **Author:** Lonny Luberts
**Requires:** None
**Source:** sethnpc.zip from dragonprime-reborn.ca

## Summary
Creates a fake player account for Seth the Bard that appears online in a chosen village and occasionally posts random (German) lines into the village chat, including teasing remarks aimed at the player who triggered it. This copy has been translated into German.

## Resurrection compatibility
**Not planned for conversion.** Seth is a fake-player NPC with German chat lines, and I am leaving him in the archive.

## What it does
- **Install:** on first install the module page asks for a password for the NPC; on submit it inserts an `accounts` row with login `sethnpc`, name "Bard Seth", level 15, 1000 attack/defense/HP, and stores its id in `npcid`.
- On each village page view:
  - Every 5 minutes (tracked in hidden setting `lastupdate`) it marks the NPC account as logged in, alive, at full HP, located in `npcloc`, and deletes all mail sent to it.
  - If the viewer is in `npcloc`, there is a 20-in-`howmuch` chance (about 1.3% at "A Lot", 0.7% at "Seldom") that Seth says something: one of 51 lines chosen at random. Lines include the three custom comments (each twice as likely), remarks about the weather, a random player's charm or (with lonnycastle) evil score, plugs for other modules if active (garlandstable, lonnycastle, voodoopriestess, potions, vesa, petra, pqgiftshop, trading), actions and insults directed at the current player, and some lines that are posted to the news instead of chat.
- **Uninstall** deletes the NPC account.

## Settings
| Setting | Description | Default |
|---|---|---|
| npcloc | Where Seth hangs out | game's village name |
| howmuch | How often Seth talks (1500 A Lot, 2000, 2500, 3000 Seldom) | 1500 |
| comment1 | Custom commentary 1 | Kommentar 1 - bitte eingeben? |
| comment2 | Custom commentary 2 | Besuche mal www.hinterzimmer.ch! |
| comment3 | Custom commentary 3 | Kommentar 3 - bitte eingeben. |
| npcid | NPC user id (set by install) | none |
| sex | NPC sex | Male |
| name | NPC name | Bard Seth |

## Player preferences
None.

## Hooks
- `village`: refreshes the NPC account and may post a comment.

## Database & files
Inserts, updates and deletes a row in `accounts`; deletes from `mail`; inserts into `commentary`; reads `module_userprefs` (lonnycastle). Logic in `modules/lib/sethnpc.php`.

## Notes
- Uses `mysql_query()` in the install path, which does not exist on PHP 7+.
- The NPC password is stored as `md5(md5(pw))`, the old core format.
- Comment 11 (`$comm11`) is never defined, so that roll posts an empty comment.
- Comments are inserted into SQL inside double quotes without escaping; a player name or custom comment containing `"` breaks the query.
- Several lines insult the current player by name; review the text before enabling on a public server. Settings labels and the default `comment2` (an advertisement for www.hinterzimmer.ch) should be changed.
- The file contains Latin-1 umlauts that may display as garbage on a UTF-8 server.
