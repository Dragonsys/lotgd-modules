# Item: Bottle of Water

`classic-lotgd/item_bottle_water.php` · **Category:** Items: Food · **Version:** 1.0 · **Author:** Gary Hartzell
**Requires:** inv (EGW Inventory Core); uses `stamina` and `travel` (EGW) prefs
**Source:** lotgd-archivist/logd_modules (from inv1.0.zip)

## Summary
A sample item for the EGW inventory system: a bottle of water that restores 1 stamina in the separate EGW stamina system. It is incomplete (there is no way to buy it) and, because of `override_forced_nav`, anyone can use it any number of times.

## Resurrection compatibility
**Not planned for conversion.** It is a sample item for that rival item system, which depends on a library that is not included.

## What it does
- **Backpack:** if the player owns any, it is listed as "Bottle of water (n)" with a nav under "Items".
- **Store:** in The In-and-Out (module `inout`), when the EGW travel pref `where` is `village.php`, a nav appears under the item's category ("Food") linking to `op=buy1`.
- **Item page:** description, weight, count, and navs Use Item / Drop 1 / Drop All via the shared `inv` include files.
- **Use:** removes one bottle and gives +1 to pref `stamina` of module `stamina`.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Item name | Bottle of water |
| category | Category | Food |
| weight | Weight (ounces) | 8 |
| description | Description | This is an 8 oz. bottle of water. Drink it when you're thirsty. |
| cost_gold | Cost in gold | 50 |
| uses | How many times the item can be used (0 = unlimited) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| how_many | How many of this item the user has | 0 |
| uses_left | How many uses are left | 0 |

## Hooks
- `inv_list` – backpack listing.
- `store_inout_items` – store nav in The In-and-Out.

## Database & files
No tables. Includes `modules/inv/item_default.php`, `item_use.php`, `item_drop1.php`, `item_dropall.php`.

## Notes
- The store link goes to `op=buy1`, but `item_bottle_water_run()` has no `buy1`/`buy`/`buy2` case, so the item cannot be bought.
- **Security:** `override_forced_nav` is set and `op=use` does not check that the player owns a bottle. Anyone can request `runmodule.php?module=item_bottle_water&op=use` repeatedly for unlimited stamina; the item count and backpack weight go negative.
- Depends on `lib/egw.php` through the inv include files (see `inv`).
