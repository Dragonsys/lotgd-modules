# Bazaar Item System

`classic-lotgd/bazaaritemsystem.php` · **Category:** Bazaar · **Version:** 0.9.3 · **Author:** Derek
**Requires:** bazaar 0.9.3, inventory 2.0
**Source:** BazaarPack0.zip from dragonprime-reborn.ca

## Summary
A Bazaar shelf ("General Shelf") for selling items from the inventory/item system to other players. Inherits the Bazaar's exploits.

## Resurrection compatibility
**Not planned for conversion.** It sells items from the inventory system through `bazaar`, which is not planned, and so needs both.

## What it does
- **Seller**: types an item name and quantity; the module checks `check_qty()` from `lib/itemhandler.php`, removes the items with `remove_item()` and stores them in serialized arrays of stock and prices. Removing gives them back with `add_item()`.
- **Buyer**: one "Buy <item> (<price> gold)" nav per stocked item; buys one at a time.

## Settings
| Setting | Description | Default |
|---|---|---|
| enabled | Can players sell item-system items | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allitems | Serialized array of items for sale and quantities | a:0:{} |
| allprices | Serialized array of item prices | a:0:{} |

## Hooks
- `bazaar-shop`, `bazaar-create`: shelf display and add/remove links.

## Database & files
Uses `lib/itemhandler.php` (from the inventory system).

## Notes
- See the Bazaar doc: negative quantities create items. The price is passed through `intval()` but can still be negative.
- The item name comes from a free-text POST field and is passed straight to the itemhandler functions; how safe that is depends on the inventory module.
- Item names are put raw into the buy URL (`&args=<name>`) without URL encoding.
- The purchase message prints the price after the price entry may have been unset.
