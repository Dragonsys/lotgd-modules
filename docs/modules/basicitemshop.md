# Basic Item Shop

`classic-lotgd/basicitemshop.php` · **Category:** Inventory · **Version:** 1.10 · **Author:** Christian Rutsch
**Requires:** None declared; needs the item system's `lib/itemhandler.php` (inventory / item tables)
**Source:** itemsystem.zip from dragonprime-reborn.ca

## Summary
"The Loiterer", a village shop for the item system that buys and sells items of class "Loot". The purchase form trusts the price sent by the browser, so items can be bought for free (see Notes).

## What it does
- **Village**: "The Loiterer" under the market nav, in every village or only in `location` if `every` is off.
- **Buy Something**: lists Loot items via the item system's `shopnav()`. Choosing one shows its gold/gem price and a quantity dropdown limited by what the player can afford (above 14 it offers stepped amounts). The item system decides how many actually fit (unique items, weight and count limits); the player pays for that many. If they cannot pay, the items are removed again.
- **Sell Something**: lists the player's sellable Loot. Sell one item type (choose quantity) for its sell value, or "sell all" Loot at 90% of total value.

## Settings
| Setting | Description | Default |
|---|---|---|
| every | Shop appears in every city | Yes |
| location | If not, the city it appears in | game's village name |

## Player preferences
None.

## Hooks
- `village`: shop nav.

## Database & files
Uses the item system's `item` and `inventory` tables and `lib/itemhandler.php` functions (`get_item`, `add_item`, `remove_item`, `get_inventory`, `get_inventory_item`, `shopnav`).

## Notes
- **Security – client-side price:** the buy form sends the unit price in hidden `gold` and `gems` POST fields, and `buy2` charges those values. A player can post `gold=0&gems=0` and get any Loot item for free, then sell it back for gold.
- **SQL injection:** in `sell2` the POSTed `quantity` is placed unescaped into `LIMIT $quantity`. The buy quantity is also not validated.
- `sellall` uses `$items{...}` string-offset syntax, a fatal error on PHP 8.
- The quantity dropdown text is German ("Stück", "Edelsteine"); the opening `<form>` tags are never closed (a second `<form>` is printed instead of `</form>`).
