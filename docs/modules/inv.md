# EGW Inventory Core

`classic-lotgd/inv.php` · **Category:** Inventory · **Version:** 1.0 Beta · **Author:** Gary Hartzell
**Requires:** None declared; needs `lib/egw.php` from the Earth Gone Wrong (EGW) core (not in stock 1.1.x or this repo)
**Source:** lotgd-archivist/logd_modules (from inv1.0.zip)

## Summary
The core of Gary Hartzell's "Earth Gone Wrong" inventory system: a backpack page that lists items, plus shared include files that each item module uses for buy, take, use and drop pages. Each item is its own module (e.g. `item_bottle_water`). It was built for the author's own server and calls an EGW library that is not included, so the backpack page fails on a stock server.

## Resurrection compatibility
**Not planned for conversion.** This is the core of a rival item system, and it calls a library that is not included.

## What it does
- Adds "Open your backpack" under an "Inventory" nav header in the village, the forest and the castle great hall (`castle_greathall` hook).
- The backpack page lists items by firing the `inv_list` hook (each item module prints its line and nav) and shows the total number of items and total weight in ounces. Empty backpack gets a short message.
- Shared include files in `modules/inv/`, used by item modules with a `$from` URL set to their own runmodule link:
  - `item_default.php` – item description, weight, how many owned; navs Use Item, Drop 1, Drop All (if more than one), Return to inventory.
  - `item_buy.php` / `item_buy2.php` – show price (gold and gems) and weight, check money, `max_weight` and `max_amount`, then deduct the cost and add the item.
  - `item_take.php` / `item_take2.php` – same as buy but free (for found items).
  - `item_use.php` – removes one item and its weight; the item module adds the effect.
  - `item_drop1.php` / `item_dropall.php` – remove one or all.
- Item counts and weights are tracked in the inventory prefs `items` and `weight`, and per item in the item module's `how_many` and `uses_left` prefs.

## Settings
| Setting | Description | Default |
|---|---|---|
| max_amount | Maximum number of items per player (0 = unlimited) | 0 |
| max_weight | Maximum total item weight per player (0 = unlimited) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| items | How many items the user has | 0 |
| weight | Weight of the user's current inventory | 0 |

## Hooks
- `village` – backpack nav.
- `forest` – backpack nav.
- `castle_greathall` – backpack nav; also sets pref `where` = `greathall` for module `custom` (an EGW module).

Provides the hook `inv_list` for item modules.

## Database & files
No tables (all data in module prefs). Include files in `modules/inv/` as listed above. Requires `lib/egw.php` (function `egw_nav()`), which is not in this repo.

## Notes
- `require_once("lib/egw.php")` in the backpack page and in every include file is fatal without the EGW core library. Replacing `egw_nav()` with `villagenav()` would be the minimal fix.
- **Security:** the module sets `override_forced_nav`, and so do its item modules. The include files do no ownership checks of their own (use/drop do not check `how_many > 0`, `item_buy2.php` does not re-check money or space), so any item module using them can be called directly with any `op`. See `item_bottle_water`.
- `item_use.php` never decrements `uses_left`; the `uses` setting has no effect.
- The file ends with blank lines after `?>`, which are sent as output.
