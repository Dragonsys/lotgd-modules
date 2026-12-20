# Ninja Merchant

`classic-lotgd/ninjamerchant.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None declared (needs Shinobi Legends' inventory module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A forest event with a travelling merchant who buys and sells inventory items. His stock is re-rolled every game day.

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- **Forest event**: chance from `ninjamerchant_chances()`, which is 100 − min(70, leftover HP) where leftover HP = max HP − level×10 − 3×DK. Players with few bought hitpoints meet him more often (weight 30–100+).
- **See what he wants** opens the shop:
  - **Buy**: a nav per item class (except those listed in `forbiddencategories`). Each class lists today's available buyable items. The detail page shows class, description, gold cost (at least 1), gem cost and charges. The buy nav only appears if the player can pay and, for unique-per-player items, doesn't already own one.
  - **Sell**: lists the player's sellable items at 60% of the item's gold and gem value, with quantity. Clicking sells one immediately, with no confirmation.
  - Every buy or sell adds 1 to the daily count. Once it reaches `maxshopping` (default 3), he says goodbye after the transaction and leaves only "Leave".
- **Daily stock** (`newday-runonce`): every buyable item rolls to be available today: Loot = findchance+30%, Scroll 30%, Potion 20%, Secret Scroll 10%, other classes 0%. Unavailable ids are stored in `forbidden`.
- **Walk away / Leave** ends the event.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxshopping | How many items can be bought per day? (1–10) | 3 |
| forbiddencategories | What categories are forbidden (comma separated) | (empty) |
| forbidden | Internal array of item ids not stocked today (view only) | (empty) |

## Player preferences
Declared under the key `preferences` (not `prefs`), so they do not appear in the user editor:
| Preference | Description | Default |
|---|---|---|
| today | Shopped today how often? | 0 |
| todaysell | Shopped today how often? (unused) | 0 |

## Hooks
- `newday-runonce`: re-rolls the stock.
- `newday`: resets `today` and `todaysell`.
- Event hook `forest`: `ninjamerchant_chances()` from `modules/ninjamerchant/ninjamerchant_chances.php`.

## Database & files
- Reads Shinobi Legends' inventory tables `item` and `inventory`, and uses `modules/inventory/lib/itemhandler.php` (`add_item_by_id`, `remove_item_by_id`, `check_qty_by_id`).
- Helper: `modules/ninjamerchant/ninjamerchant_chances.php`.

## Notes
- The daily limit is soft. Reaching it only hides the "Back" nav after a transaction. The investigate page still offers all buy and sell navs (with a "one more shopping" message), and a new forest encounter starts fresh, so players can trade far more than `maxshopping` per day.
- Sell prices and item ids travel in the query string (`sellgold`, `sellgems`, `sellitem`). Forced navigation prevents tampering, but the sale is not re-checked server-side.
- The category is put into SQL as `class='$class'` without escaping. It only comes from offered navs, but a class name with an apostrophe breaks the query.
- See also ninjamerchantstore, a village-shop copy of this module.
