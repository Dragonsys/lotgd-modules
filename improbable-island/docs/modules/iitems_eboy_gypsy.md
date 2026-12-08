# IItems - eBoy's Trading Station Gypsy Integration

`improbable-island/modules/iitems_eboy_gypsy.php` · **Category:** IItems · **Version:** 2009-08-04 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs `iitems`, `cityprefs`, and an eBoy trading module)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets players pay the gypsy to see eBoy's buy/sell prices and stock in every outpost, for trading between towns. In this copy it reads data that nothing writes any more, so it likely shows empty tables.

## What it does
- At the gypsy, adds "Check prices at eBoy's" for `cost` gems (cigarettes, default 2) with a short pitch.
- Paying shows, for each city in the `cityprefs` table, a table of items with buying price, selling price and stock. Prices below 10 are shown as 10; the "buying at" price is 50% of the selling price when stock is below 3, otherwise 70%.
- Without enough gems the player is told so and nothing is charged.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost in cigarettes (gems) to see all of eBoy's prices | 2 |

## Player preferences
None.

## Hooks
- `gypsy` – adds the offer and nav.

## Database & files
Reads the `cityprefs` table and the per-city object pref `eboytrades-intelligent` of module `iitems_eboy_intelligent`.

## Notes
- The `eboytrades-intelligent` object pref is never written by the `iitems_eboy_intelligent` in this repo (the write is commented out; that module now stores prices as item settings). So `$eboy` is not an array, `foreach` warns, and each city shows an empty table.
- Item names come from `iitems_get_item_details()` (old `iitems` table) while eBoy's current code uses II's core item settings; the two systems do not match.
- Needs the II version of `cityprefs` (its `cityprefs` table).
