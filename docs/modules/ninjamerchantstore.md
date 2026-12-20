# Ninja Merchant Village Shop

`classic-lotgd/ninjamerchantstore.php` · **Category:** Village · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None declared (needs Shinobi Legends' inventory module and its Sunagakure village)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A village-shop copy of the Ninja Merchant, placed in Shinobi Legends' Sunagakure village. It always sells Loot items, plus one rotating "special offer" item per day in limited quantity.

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- **Sunagakure village**, market section: "Ninja Merchant's Items".
- **Shop front**: a nav per item class. "Loot" is always listed, followed by the other classes not in `forbiddencategories`.
- **Item details and buying** work as in ninjamerchant: class, description, gold (at least 1) and gem cost, and a buy nav if affordable and not an already-owned unique item.
- **Special offer**: each game day at most one non-Loot item is available, chosen by the daily roll (Scroll 30%, Potion 20%, Secret Scroll 10%, and the first hit wins). A player may buy one special per day, and the server-wide stock `specialoffer` is reset to 10 every game day.
- Loot items also roll daily (findchance+30%).
- The selling code is still present, but the Sell nav is commented out, so players cannot sell here.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxshopping | How many items can be bought per day? (1–10) | 3 |
| forbiddencategories | What categories are forbidden (comma separated) | (empty) |
| specialoffer | Quantity of the special offer | 10 |
| forbidden | Internal array of item ids not stocked today (view only) | (empty) |

## Player preferences
Declared under the key `preferences` (not `prefs`), so they do not appear in the user editor:
| Preference | Description | Default |
|---|---|---|
| today | Shopped today how often? | 0 |
| todaysell | Shopped today how often? (unused) | 0 |
| boughtspecialtoday | Bought a special offer today? | 0 |

## Hooks
- `newday-runonce`: re-rolls stock and resets `specialoffer` to 10.
- `newday`: resets the player's daily counters.
- `village-Sunagakure`: shop nav (city exists only with Shinobi Legends' race/city setup, for example racesystem).

## Database & files
- Reads the inventory tables `item` and `inventory`; uses `modules/inventory/lib/itemhandler.php`.
- `modules/ninjamerchantstore/ninjamerchantstore_chances.php` is included in the folder but never used, since this module has no event hook.

## Notes
- `newday-runonce` always resets `specialoffer` to the literal 10, so changing the setting has no lasting effect.
- `maxshopping` is soft, as in ninjamerchant. The shop front always lists the categories, so the daily limit only affects the "Back" nav after a purchase.
- Leftover `debug($sql); debug($out);` in the category function.
- The special-offer check happens on the detail page, not on the buy step.
- The daily roll walks all buyable items in random order. Once the special item is found, every later item, Loot included, is marked unavailable, so less Loot is stocked than findchance+30% suggests.
