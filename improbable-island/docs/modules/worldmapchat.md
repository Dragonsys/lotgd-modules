# World Map Chat

`improbable-island/modules/worldmapchat.php` · **Category:** Experimental · **Version:** 2009-09-02 · **Author:** Dan Hall
**Requires:** None declared (needs worldmapen)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An early version of chat on world map squares. The hook handler is now empty (its code is commented out), and worldmapen itself shows map chat, so this module adds nothing.

## What it does
- The `worldmap_belowmap` handler contains only commented-out code.
- The run page (not linked from anywhere) shows a commentary area for the player's current map square (`worldmap-<x,y,z>`) and a link back to the map.

## Settings
None.

## Player preferences
None.

## Hooks
- `worldmap_belowmap` – no effect.

## Database & files
None.

## Notes
- The handler's condition uses `httpget` as a bare word instead of a function call. PHP 7 treats it as the string "httpget" (always true) with a warning; PHP 8 throws a fatal error on every world map page.
