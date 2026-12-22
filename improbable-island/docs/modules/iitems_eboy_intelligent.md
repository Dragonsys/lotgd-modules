# IItems - eBoy's Trading Station

`improbable-island/modules/iitems_eboy_intelligent.php` · **Category:** IItems · **Version:** 2009-10-01 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs Improbable Island's core item system, `iitems`, `cityprefs`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A player-driven item market in every outpost: eBoy buys and sells items, and prices follow stock levels and player count. This copy is half-converted from the old `iitems` module to II's later core item system and is not usable as it stands.

## What it does
- Adds "eBoy's Trading Station" to the village market nav.
- The page lists every item flagged `eboy` with description, weight, stock, buy and sell prices for the current city (`cityid` from II's `get_cityprefs_cityid()`).
- **Prices** (`eboy_updateprices`, run on each visit): with stock, price = round(active players / stock × multiplier); with no stock, price = active players × multiplier; minimum 10. eBoy pays 50% of the price when his stock is below 3, otherwise 70%.
- **Buy**: if the price in the link still matches the current price and stock is above 0, the item is given, its price is deducted from gold and stock drops by 1. If the price changed, eBoy refuses.
- **Sell**: if the price still matches, one of the player's items in the "main" carrier is deleted, the player gets 50%/70% of the price, and stock rises by 1.
- **Each game day** (`newday-runonce`): per city and item, the price multiplier goes up 0.1 if stock is below players/10 and down 0.1 if above players/5, clamped to 0.1–50.
- `items-returnlinks` registers eBoy as a return target for II's core inventory page (`inventory.php?items_context=eboy`).

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – nav in the market section.
- `newday-runonce` – adjusts multipliers.
- `items-returnlinks` – return link for II's inventory page.

## Database & files
Stores stock, price and multiplier as item settings (`eboy_stock_<cityid>`, `eboy_price_<cityid>`, `eboy_multiplier_<cityid>`) through II core functions (`get_item_setting`, `set_item_setting`, `increment_item_setting`, `give_item`, `has_item`, `delete_item`), not included in this repo. Reads `accounts` (count of unlocked accounts) and the `cityprefs` table. Images from `images/items/`.

## Notes
- Mixed item systems: the item list is fetched with `iitems_get_item_details("eboy")`, which looks up a single item whose local name is "eboy" rather than all items with the `eboy` flag (the intended `get_items_with_settings("eboy")` is commented out). As written the market lists nothing useful.
- The new-day code compares `$settings['stock']` instead of `eboy_stock_<cityid>`, and adds `eboy_dailyadd` to the multiplier instead of to stock.
- `$inventory` is only filled if II core already loaded it; the call meant to load it discards its return value.
- Sell does not check the result of `has_item()` before paying; if the page's item list is stale, a player could be paid for an item they no longer have. Buy does not check gold again either. Both simply trust the links on the previous page.
- Needs II core (`lib/cityprefs.php`, `lib/items` functions, `inventory.php`); not portable to stock without rewriting.
