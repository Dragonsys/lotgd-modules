# Inventory Viewer for Admins

`classic-lotgd/inventoryviewer.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Christian Rutsch
**Requires:** None declared (needs the inventory module)
**Source:** itemsystem.zip from dragonprime-reborn.ca

## Summary
Shows a player's item inventory inside the Grotto user editor and lets the admin add or delete items.

## What it does
- In the user editor an "Inventar" section lists each item (class / name, sell gold, gems, charges) with a checkbox and a "Löschen" (delete) link.
- A dropdown "Ein Item an den Spieler geben" adds one item of the chosen type to the player when the user form is saved.
- Checked items are deleted on save; the delete link removes a single item immediately.
- Labels and messages are in German.

## Settings
None.

## Player preferences
None.

## Hooks
- `modifyuserview` – inventory section in the user editor.

## Database & files
Reads/deletes rows in `inventory`, reads `item` (cached as `allitems` for an hour).

## Notes
- The posted `deleteitemarray[]` values are joined into `DELETE ... WHERE invid IN (...)` unescaped (admin-only input).
- The file starts with the short open tag `<?`, which fails where `short_open_tag` is off.
