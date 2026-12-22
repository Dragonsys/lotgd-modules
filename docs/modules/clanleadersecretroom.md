# Clanleader Secret Room (Chatroom)

`classic-lotgd/clanleadersecretroom.php` · **Category:** Gypsy · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Two private chat rooms behind the Gypsy's curtain for clan leaders and founders of all clans.

## What it does
- At the Gypsy, players with clan rank 30 or higher (Leader/Founder) and a clan see "Secret Conversation Room #1" and "#2".
- Each room is a commentary area (30 lines, "converses") with navs to the other room, the village and the Gypsy.

## Settings
None.

## Player preferences
None.

## Hooks
- `gypsy` (priority 50) – shows the room navs.

## Database & files
Commentary sections `clsecretroom-1` and `clsecretroom-2`.

## Notes
- Uses `commentdisplay()`, available in DragonPrime 1.1.x.
- The run page does not check clan rank again; it trusts the links that lead to it.
- Rank 30 is hard-coded rather than using `CLAN_LEADER`.
