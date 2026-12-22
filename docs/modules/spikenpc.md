# NPC Characters - Spike

`classic-lotgd/spikenpc.php` · **Category:** NPCs · **Version:** 1.21 · **Author:** Original code by Lonny Luberts, modified by Jim Lunsford
**Requires:** None
**Source:** spikenpc98.zip from dragonprime-reborn.ca

## Summary
Creates a fake player account, "Vampire Spike" (from Buffy), that appears online in a chosen village and randomly posts Buffy-style quips and insults into the village chat, or into the news. Old code that uses `mysql_*` functions and will not run on PHP 7+.

## Resurrection compatibility
**Not planned for conversion.** It is old code built on `mysql_*` functions that will not run on PHP 7 or later.

## What it does
- **Install:** asks the admin for a password for the NPC, then inserts an account with login `spikenpc` (level 15, 1000 HP/attack/defence, title "Vampire") and stores its account id in `npcid`. If the account already exists it is reused.
- **Village:** every village page view:
  - At most every 5 minutes, the NPC account is marked logged in, alive, with 1000 HP, located in `npcloc`, and all mail sent to it is deleted.
  - If the viewer is in `npcloc`, a random roll of 1..`howmuch` below 100 (roughly 7%/5%/4%/3% for A Lot/Quite a Bit/Less/Seldom) makes Spike say one of 51 lines: the three custom comments, Spike quotes, emotes, or insults using the viewing player's name and weapon. Lines tagged `*news*` go to the news instead.
- **Uninstall:** deletes the NPC account.

## Settings
| Setting | Description | Default |
|---|---|---|
| npcloc | Where does Spike hang out? | village name setting |
| howmuch | How much does Spike say? (1500 A Lot, 2000 Quite a Bit, 2500 Less, 3000 Seldom) | none |
| comment1 | Custom commentary 1 | I am insane. Whats your excuse? |
| comment2 | Custom commentary 2 | I love syphilis more than you. |
| comment3 | Custom commentary 3 | I know you haven't been in the game for awhile mate, but we still do kill people. |
| npcid | NPC user id | (set on install) |
| sex | NPC sex (0 male, 1 female) | 0 |
| name | NPC name | `!Vampire `1Spike |

An undeclared setting `lastupdate` stores the next refresh time.

## Player preferences
None.

## Hooks
- `village` – keeps the NPC online and posts random commentary.

## Database & files
Inserts into, updates and deletes from `accounts`; inserts into `commentary`; deletes from `mail`; writes news.

## Notes
- Uses `mysql_query()` directly, removed in PHP 7; the module fatals on modern PHP.
- The commentary INSERT puts the viewing player's name and weapon inside a double-quoted SQL string without escaping; a name, title or weapon name containing `"` breaks the query, and could inject SQL if players can set custom names/weapons.
- `spikenpc_dohook()` does not return `$args`.
- The admin-chosen password is sent as a plain form field during install; the module reads `$_POST['pw']` directly. The NPC's specialty is set to `1` (an old core code).
- `howmuch` has no default; until set, Spike talks on almost every village view.
- Many lines insult the viewing player by name, and some content is crude; review before enabling.
