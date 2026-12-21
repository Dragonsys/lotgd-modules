# Aris Stones HoF

`classic-lotgd/stones_hof.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Excalibur converted by Dragon89
**Requires:** None (reads the `stones` table of the Aris Stones module)
**Source:** stones.zip from dragonprime-reborn.ca

## Summary
A Hall of Fame page listing the 20 "Aris' Stones" and which player currently owns each one. Only useful together with the Aris Stones forest module that creates and fills the `stones` table.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [The Rune Stones](runestones.md) (`runestones`), replaces it: a new module for Resurrection Enhanced with the same idea, in [enhanced/runestones/](../../enhanced/runestones/README.md).

## What it does
- Adds an "Aris Stones" section with a "Stone Owners" link to the Hall of Fame.
- The page shows a table of stones 1–20 (Poker's Stone, Love's Stone, ... Diamond's Stone). For each stone it looks up the owner in the `stones` table; unowned stones show as "Unknown" / "Available".
- The viewing player's own row is highlighted in green.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-hof` – adds the Stone Owners link.

## Database & files
Reads `stones` (columns `stone`, `owner`) and `accounts`. Does not create the table.

## Notes
- Runs 20–40 single-row queries per page view instead of one join.
- `{$rown[name]}` uses an unquoted array key inside a string; this is a fatal "undefined constant" error on PHP 8.
- If a stone row points at a deleted account, the owner name is blank.
