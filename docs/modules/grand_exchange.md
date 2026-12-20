# Grand Exchange

`classic-lotgd/grand_exchange.php` · **Category:** Market · **Version:** 1.0.2 · **Author:** Legend Continuum Team
**Requires:** inventory (for selling and buying items); a namespaced LotGD core (`Lotgd\…` classes, Doctrine DBAL), see Notes
**Source:** lotgd-archivist/lotgd_avanae (modules)

## Summary
A player-to-player marketplace in the village where players post buy offers (gold/gems held in escrow) and sell offers (items removed from inventory and held) for items of the `inventory` module, and other players fill them. Well structured, with transactions and escrow, but it is written for a modernised core (`Lotgd\Http`, `Lotgd\MySQL\Database`, `Lotgd\Nav`, Doctrine) and will not load on stock 1.1.x.

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- Adds "Grand Exchange" to the village Market nav section.
- **Overview:** two boards, active sell offers and active buy offers, with item image (if found), price per item in gold/gems, remaining/total quantity, owner and date. Players can buy from a sell offer or fill a buy offer with a quantity field.
- **Create a Buy Offer:** search the item table, pick an item, enter quantity and gold/gems per item. The full cost is deducted from the player immediately and held on the offer.
- **Create a Sell Offer** (only if `inventory` is active): pick an unequipped item from the inventory, enter quantity and price. The item rows are removed from the inventory and copied (special value, sell values, charges) into `grand_exchange_items`.
- **Buying from a sell offer:** buyer pays price × quantity; the seller's account is credited (minus `transaction_tax_percent`) directly in the database; the items are added to the buyer's inventory.
- **Filling a buy offer:** the seller's unequipped copies are removed, the seller is paid from the held funds (minus tax), and the items go to the buyer's inventory.
- **Manage My Offers:** list of the player's offers; cancelling refunds held gold/gems (buy offers) or returns held items (sell offers).
- At most `offer_limit` active offers per player. Players cannot fill their own offers.
- **Item images:** looked up by item name (several slug variants, png/jpg/gif/webp) in `<game root>/grand_exchange/items/`. The ~4,400 images are in this repo at `modules/grand_exchange/items/`; copy that folder to the game root for them to show.

## Settings
| Setting | Description | Default |
|---|---|---|
| offer_limit | Maximum active buy or sell offers per player | 8 |
| transaction_tax_percent | Percent fee removed from successful trades | 0 |

## Player preferences
None.

## Hooks
- `village` – "Grand Exchange" nav in the market section.

## Database & files
- Creates `grand_exchange` (offers: type, item, quantities, prices, held gold/gems, status, timestamps) and `grand_exchange_items` (held item rows), InnoDB with foreign keys to `accounts`, `item` and each other. Renames older `module_grand_exchange_offers`/`module_grand_exchange_offer_items` tables if found. Schema is checked on every page load.
- Uses the `inventory` module's `item` and `inventory` tables and `modules/inventory/lib/itemhandler.php` (`get_item`, `add_item_by_id`; both exist in this repo's copy).
- `modules/grand_exchange/items.sql`: a phpMyAdmin dump (Dutch comments) that creates `lotgd_item` and inserts about 3,500 items matching the images. The table name has a hard-coded `lotgd_` prefix and the `CREATE TABLE` fails if the table already exists.
- `modules/grand_exchange/items/`: item images (see above).

## Notes
- **Not stock 1.1.x:** uses `declare(strict_types=1)`, `Lotgd\Http`, `Lotgd\MySQL\Database` (`prefix`, `tableExists`, `getDoctrineConnection`, …), `Lotgd\Nav`, `Lotgd\Output`, `Lotgd\Translator`. Porting means replacing these with `httpget/httppost`, `db_*` and `addnav` calls.
- The foreign key to `item(itemid)` requires the inventory module's `item` table to exist and be InnoDB before the module is installed.
- `add_item_by_id()` returns false (and adds nothing) when the receiving player's inventory is full or the item is unique; Grand Exchange ignores that result, so the buyer pays and the items are lost.
- Sellers are paid with a direct `UPDATE accounts SET gold = gold + …`; if the seller is online at that moment, their session save can overwrite the payment.
- Offers are read without row locks (`SELECT … FOR UPDATE`), so two simultaneous buyers could both fill the last units.
- All POST numbers are cast to int and clamped at 0 or 1, and offer ownership is checked on cancel; no injectable input was found.
