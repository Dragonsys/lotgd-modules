# Clan Rooms (Chatroom)

`classic-lotgd/clanrooms.php` · **Category:** Clan · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A private chat room per clan for its senior ranks.

## What it does
- In the clan hall, members with rank Administrative or higher (`CLAN_ADMINISTRATIVE`, or 25 on cores without that constant) see "Secret Conversation Room".
- The room is a commentary area (30 lines, "converses") unique to the player's clan.

## Settings
None.

## Player preferences
None.

## Hooks
- `clanhall` (priority 50) – room nav.

## Database & files
Commentary section `clanrooms-<clanid>`.

## Notes
- The run page does not check rank again; it trusts the links that lead to it.
