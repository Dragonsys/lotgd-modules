# NPC Characters - Cedrick

`classic-lotgd/cedricknpc.php` · **Category:** NPCs · **Version:** 2.0 · **Author:** Lonny Luberts
**Requires:** None
**Source:** cedricknpc.zip from dragonprime-reborn.ca

## Summary
Creates a fake player account, "Barkeep Cedrick", that always appears online and occasionally posts random chat lines (many of them insults aimed at the current player) in the village. Uses removed `mysql_*` functions, so it does not work on PHP 7 or later.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert Cedrick.

## What it does
- **Install:** asks for a password, then inserts an account with login `cedricknpc` (level 15, attack/defence 1000, 1000 HP) and stores its id in `npcid`.
- **Every village page view:**
  - Every 5 minutes, the NPC account is refreshed: marked logged in, alive, `laston` 5 minutes in the future, located in `npcloc`, HP 1000, and all mail to it is deleted.
  - In `npcloc`, two rolls must pass (below 21 and then below 100 out of `howmuch`; about 1 in 1,100 village views at the default 1500), then Cedrick says something: one of the three custom lines, a stock greeting, an emote such as hugging, slapping or kicking the player who loaded the page, an insult naming that player, or a fake news line ("... has fallen and can't get up").
- **Uninstall:** deletes the NPC account.

## Settings
| Setting | Description | Default |
|---|---|---|
| npcloc | Where Cedrick hangs out | default village |
| howmuch | How much Cedrick talks (1500 A Lot, 2000 Quite a Bit, 2500 Less, 3000 Seldom) | 1500 |
| comment1 | Custom comment 1 | A Barkeeps's Work is never done. |
| comment2 | Custom comment 2 | Come over to the Inn... I will get you a refreshment. |
| comment3 | Custom comment 3 | So many ales - so little time. |
| npcid | NPC account id (set by install) | (empty) |
| sex | NPC sex | Male |
| name | NPC name | Barkeep Cedrick |

Hidden setting `lastupdate` stores the next refresh time.

## Player preferences
None.

## Hooks
- `village`: refresh and random comment.

## Database & files
- Inserts/updates/deletes a row in `accounts`; inserts into `commentary`; deletes from `mail`; adds `news`.
- Helper: `modules/lib/cedricknpc.php` (update and comment functions). The download also contains a copy at `modules/cedricknpc/lib/cedricknpc.php` (identical) and `modules/cedricknpc/readme.txt`, which says the lib file must be placed in `modules/lib`.

## Notes
- Uses `mysql_query()` (removed in PHP 7), so install, uninstall, refresh and comments fail on modern PHP.
- The comment INSERT builds SQL from the current player's name and weapon without escaping (inside double quotes). A name or custom weapon name containing `"` breaks the query and is an SQL injection route if players can set custom weapon names.
- Comments go into the section in the global `$texts['section']`, i.e. the village page's chat.
- The NPC account appears in online lists and may be attackable in PvP depending on other modules; the `name`, `sex` settings are only used for text, not written to the account.
- The insults and "wedgie"/"kick-me" emotes target whoever loads the page; consider whether that suits your community.
