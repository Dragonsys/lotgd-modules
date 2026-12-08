# Test Server Message

`improbable-island/modules/testservermessage.php` · **Category:** Improbable Labs · **Version:** 2010-04-08 · **Author:** Dan Hall
**Requires:** None declared (needs worldmapen)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Despite the name, this is a copy of the world map chat page ("Look around for other people"). It registers the wrong hook, so it never shows anything.

## What it does
- The handler adds **Look around for other people** on the world map (`worldnav`), but the module registers `village` instead, so the link never appears.
- The run page shows a commentary area for the player's current map square (`worldmap-<x,y,z>` from worldmapen) and a link back to the map.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – registered, but there is no handler for it (the handler is for `worldnav`).

## Database & files
None.

## Notes
- Same run page as worldmapchat. Dead code as written.
