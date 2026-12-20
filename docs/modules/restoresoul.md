# Restore Soul from Graveyard

`classic-lotgd/restoresoul.php` · **Category:** Shades · **Version:** 1.0 · **Author:** SexyCook
**Requires:** None
**Source:** restoresoul.zip from dragonprime-reborn.ca

## Summary
Adds a graveyard link that lets a dead player pay favor to Ramius to restore their soul points to full.

## Resurrection compatibility
**Not planned for conversion.** The Mausoleum already restores souls for favor.

## What it does
- On the graveyard main page (not during a fight), if soul points are below maximum, a "Restore Your Soul (N favor)" link appears under Ramius.
- Maximum soul points are `level * 5 + 50`. The cost is `round(10 * missing / max)` favor, so at most 10 favor.
- With enough favor the cost is deducted and soul points are set to maximum; otherwise Ramius throws the player out. The page then offers the usual graveyard links (torment, warrior list, Shades, Mausoleum).

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-graveyard`: the restore link.

## Database & files
None.

## Notes
- The file calls `require_once("common.php")` at the top, which is unusual for a module but harmless since core is already loaded.
