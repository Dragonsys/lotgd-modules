# Collectibles Shop

`classic-lotgd/collectshop.php` · **Category:** Collectibles · **Version:** 1.1 · **Author:** Dorian and eph
**Requires:** collecteditor
**Source:** collectibles.zip from dragonprime-reborn.ca

## Summary
Up to seven village souvenir shops selling purely decorative collectibles for gold and gems. Each item can be owned once; stock rotates daily by rarity, and collections can be viewed from the village, preferences and player bios.

## What it does
- **Shops**: seven configurable shops (categories 0–6), each with a name, open/closed switch, village and flavour text. Defaults: Souvenirs deLuxe, Dwarven Souvenirs, Elvish Souvenirs, Mystery Shoppe, Faerie Trinkets, Souvenirs from Iceland, Rural Keepsakes, all in the main village. Each open shop in the player's village gets a market nav.
- **Shop page**: lists the category's items that are in stock today and whose dragon-kill requirement the player meets, with picture and gold/gem price. Items already owned say "Already bought!". Purchase deducts the cost and records ownership.
- **Daily restock** (server new day): each item is in stock if a roll of 1–100 is at least its rarity, so rarity 30 is available about 71% of days. A news line announces the restock.
- **Viewing collections**: "Collectibles" in the village and "View collectibles" on the preferences page show the player's own items by category, 10 per page; a "View collectibles" nav on player bios shows another player's collection.
- Optional graphics credit line at the bottom of shops (`showcredit`, `graphcredit`).

## Settings
| Setting | Description | Default |
|---|---|---|
| collectshopname0–6 | Name of each shop | see above |
| collectshoponoff0–6 | Is the shop open? | 1 |
| collectshoploc0–6 | Where each shop appears | main village |
| collectshopdesc0–6 | Flavour text for each shop | short descriptions |
| showcredit | Show graphic credits at shop bottom | 0 |
| graphcredit | Artist names for the graphics | empty |

## Player preferences
None (ownership is in the `cowner` table).

## Hooks
- `newday-runonce`: rerolls stock into `crare` and posts news.
- `village`: shop navs and "Collectibles" view.
- `changesetting`: follows village renames.
- `footer-prefs`: "View collectibles".
- `biotop`: "View collectibles" on bios.

## Database & files
Uses `collect`, `cowner`, `crare` (created by Collectibles Editor). Shop code in `modules/lib/collectshop.php`. Item images are referenced from `images/collect/`, not included.

## Notes
- If several shops share one village, every nav opens the same page and the shop shown is the last matching one; only that category is sold.
- The page adds the purchase link to the allowed navs even for items already owned, so a player can buy the same item again by requesting that URL. Duplicates are inserted into `cowner`.
- The bio view looks the player up by `login`, using the `char` value from `bio.php`; on versions where bios use account ids the lookup finds nobody.
- `collectshop_reset()` (drop and recreate `cowner`) is never called and uses the obsolete `TYPE=MyISAM` syntax.
