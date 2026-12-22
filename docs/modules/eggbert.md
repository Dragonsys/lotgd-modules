# Eggbert

`classic-lotgd/eggbert.php` · **Category:** Holidays|Easter Holiday · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None declared (needs the Shinobi Legends inventory module and core function `datedifference_events()`)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A seasonal Easter shop: in the weeks before 27 April a chicken-like vendor sets up in one village and buys one Easter egg item per player per year for donation points or gems.

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- On the village page it uses `datedifference_events("04-27")` to see how far away 27 April is:
  - 1–27 days: a centred banner says Eggbert is in town (or in the configured village) for N hours M minutes; in his village a "Eggbert's Eggs" link appears in the fight nav section.
  - 28–34 days: "Eggbert will soon be in <village> for Easter...".
- In the shop, if the player owns inventory item id 201 (the egg) and has not sold one this year, they can "Sell your egg" for either 200 donation points or 30 gems (both hard-coded). The egg is removed and `visited` is set to the current year.

## Settings
| Setting | Description | Default |
|---|---|---|
| basechance | Base chance (1–50; not used in the code) | 10 |
| location | Where Eggbert is located | village name |
| name | Vendor name | `lEggbert |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visited | Year the player last sold an egg | 2011 |

## Hooks
- `village`: countdown banner and shop link.

## Database & files
Uses `modules/inventory/lib/itemhandler.php` (`get_inventory_item`, `remove_item_by_id`) with hard-coded item id 201.

## Notes
- `datedifference_events()` is not a standard core function (Shinobi Legends core addition); without it the village page fails while the module is active.
- The egg item and its id 201 must exist in your inventory module; nothing in this module hands out eggs.
- `reallysell` doesn't check again that the player still has the egg or hasn't already sold this year; it trusts that players only arrive through the game's navigation.
- `basechance` is never read.
