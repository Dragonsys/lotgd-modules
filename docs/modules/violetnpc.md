# NPC Characters - Violet

`classic-lotgd/violetnpc.php` · **Category:** NPCs · **Version:** 2.0 · **Author:** Lonny Luberts
**Requires:** None
**Source:** violetnpc.zip from dragonprime-reborn.ca

## Summary
Creates an NPC account, "Barmaid Violet", who appears online and occasionally says things in village chat: greetings, gossip about random players, references to other installed modules, and insults aimed at the player viewing the page.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this barmaid NPC unconverted.

## What it does
- **Install:** asks the admin for a password and creates the account `violetnpc` (level 15, 1000 HP/attack/defence), storing its id in `npcid`. If whoshere is active, sets her location there. Uninstall deletes the account.
- **On every village page view:**
  - Every 5 minutes (setting `lastupdate`) the NPC is marked logged in, alive, last seen 5 minutes in the future and located in `npcloc`, so she shows as online; all mail sent to her is deleted.
  - If the viewer is in `npcloc`, with a chance of 20 in `howmuch` (about 1.3% at 1500), Violet posts one of 51 lines to that village's chat:
    - the three custom comments,
    - gossip using random other players' names, charm, and (if those modules are installed) their lonnycastle alignment or jobs job,
    - plugs for other modules if active (weather, garlandstable, lonnycastle, voodoopriestess, potions, `vesa`, petra, pqgiftshop, trading),
    - emotes and insults naming the viewing player and their weapon,
    - three lines that become news items instead of chat.

## Settings
| Setting | Description | Default |
|---|---|---|
| npcloc | Where Violet hangs out | capital |
| howmuch | How much Violet says (1500 A Lot, 2000 Quite a Bit, 2500 Less, 3000 Seldom) | (none) |
| comment1 | Custom commentary 1 | A Barmaid's Work is never done. |
| comment2 | Custom commentary 2 | Come over to the Inn... I will get you a refreshment. |
| comment3 | Custom commentary 3 | So many warriors - so little time. |
| npcid | NPC user id | (set on install) |
| sex | NPC sex (1 Female, 0 Male) | (none) |
| name | NPC name | `%Barmaid `5Violet |

## Player preferences
None.

## Hooks
- `village`: NPC upkeep and random chat.

## Database & files
- Creates/deletes an `accounts` row; updates it; deletes from `mail`; inserts into `commentary`; reads `accounts` and `module_userprefs` for gossip.
- Helper file `modules/lib/violetnpc.php` (update and comment code), loaded only when needed. `modules/violetnpc/readme.txt` says to upload this lib file into `modules/lib/`.

## Notes
- `howmuch` has no default; until settings are saved, `e_rand(1, 0)` is always below 21, so Violet posts on every village page view in her location.
- Comments are inserted into SQL inside double quotes without escaping, and include the viewer's weapon name and other players' names. A weapon name containing `"` (possible with modules that let players name weapons) would break or alter the query.
- The NPC is a real, loginable account with high stats, and is shown as online permanently.
- Several insult lines are crude; review them before enabling.
- The module check for the gem shop uses `vesa` (the module is `vessa`).
