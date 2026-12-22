# Ramius liebling

`classic-lotgd/ramiusdarling.php` · **Category:** Graveyard · **Version:** 1.00 · **Author:** Twilight
**Requires:** None
**Source:** lotgd-archivist/dragonprime_lotgd.de (2022-05-18/modules)

## Summary
A small flavour module that shows a gravestone naming the player with the most resurrections as "Ramius' Darling" (Ramius Liebling). Text is German.

## Resurrection compatibility
**Not planned for conversion.** It is only a decoration, with no gameplay.

## What it does
- In the Shades and at the Veterans' Club (rock), it prints a German gravestone inscription: "As the most suicidal warrior, <name> has earned the title 'Ramius' Darling' for <n> resurrections."
- The player is the one with the highest `resurrections` count, excluding locked accounts and accounts with the hide-from-leaderboard superuser flag.

## Settings
None.

## Player preferences
None.

## Hooks
- `shades` – shows the inscription.
- `rock` – shows the inscription.

## Database & files
Reads `accounts` (one query per page view). No tables.

## Notes
- Prints a debug line with the SQL (`debug($sql)`), visible to admins with debug output on.
- German text is Latin-1 encoded (umlauts), which shows garbled on a UTF-8 server.
