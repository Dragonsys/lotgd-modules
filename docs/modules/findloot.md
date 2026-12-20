# Find Loot

`classic-lotgd/findloot.php` · **Category:** Inventory · **Version:** 1.01 · **Author:** Christian Rutsch
**Requires:** None declared (needs the item system's `lib/itemhandler.php`)
**Source:** itemsystem.zip from dragonprime-reborn.ca

## Summary
Part of Christian Rutsch's item/inventory system: after winning a forest or travel fight, the player may find a random "Loot" item on the creature's body. The admin must create items with class "Loot" in the item editor for anything to drop.

## What it does
- After a won battle: `wkchance`% chance (default 12) after a forest fight, `tvchance`% (default 15) after a travel fight.
- On success it picks a random item of class `Loot` via `get_random_item("Loot")` (which also rolls against each item's own `findchance`) and adds it to the inventory. Message: "Searching the lifeless body of X you find a Y."
- If no Loot item qualifies, or the inventory refuses it (count/weight limits in the item system), nothing is shown.
- On the `hw-preserve` hook it deletes all Loot-class items from the player's inventory.

## Settings
| Setting | Description | Default |
|---|---|---|
| wkchance | Chance (%) to find loot after a forest fight | 12 |
| tvchance | Chance (%) to find loot after a travel fight | 15 |

## Player preferences
None.

## Hooks
- `battle-victory`: loot roll for forest and travel fights.
- `hw-preserve`: removes the player's Loot items (hook raised by another module; no module in this repo raises it).

## Database & files
Uses the item system tables `item` and `inventory`. Requires `lib/itemhandler.php` from the item system (a copy is in `modules/basicitemshop/lib/itemhandler.php`).

## Notes
- No `requires` entry for the inventory/item system, although it fails without `lib/itemhandler.php`.
- Install prints a debug reminder to create items with class "Loot".
