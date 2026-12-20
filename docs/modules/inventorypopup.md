# Inventory Popup System

`classic-lotgd/inventorypopup.php` · **Category:** Inventory · **Version:** 1.0 · **Author:** Christian Rutsch
**Requires:** None declared (needs the inventory module and its libraries)
**Source:** itemsystem.zip from dragonprime-reborn.ca

## Summary
Adds an "Open Inventory" link to the character stats that opens a popup listing the player's items, with buttons to equip/unequip, activate and drop them.

## What it does
- **Character stats:** "Inventory – Open Inventory" under Equipment Info opens the popup.
- **Popup:** a tabbed table of the player's items grouped by equip slot ("Miscellaneous") and "Unequippables", with name, quantity, value and links: Equip/Unequip (fires the `equip-item`/`unequip-item` hooks used by inv_statvalues), Activate (applies the item buff and/or runs its effect, consumes a charge or the item), Drop and Drop all.

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats` – popup link.

## Database & files
Reads/updates the `item` and `inventory` tables; uses `lib/itemhandler.php`, `lib/itemeffects.php`, `lib/sanitize.php`.

## Notes
- **Forced navigation is off** (`override_forced_nav`), so every query-string value is attacker-controlled:
  - `op2=equip&id=...` and `op2=unequip&id=...` put `id` unquoted into UPDATE statements (SQL injection), and fire `equip-item` for any item id without checking ownership. With inv_statvalues active, repeatedly requesting equip for an item the player does not own adds that item's attack/defense/HP bonus every time.
  - `op2=drop&invid=...` and `op2=dropall&qty=...` pass raw values into `remove_item()`, which builds `... AND invid = $invid LIMIT $qty` (SQL injection).
- Equipping also unequips same-slot items of every player (no user filter), firing `unequip-item` for each.
- The charstats nav is added as a header (`addnav` with one argument) rather than a link; harmless here because forced nav is overridden.
- Declares `inventory_showform()`, also declared in `modules/inventory/run/case_charstat.php` (redeclare fatal if both run).
