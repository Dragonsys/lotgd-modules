# Inventory Item Shop

`improbable-island/modules/iitems_invshop.php` · **Category:** Items · **Version:** 2010-09-15 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs Improbable Island's core item system)
**Source:** lotgd-archivist/Improbable-Island

## Summary
"The Luggage Hut" in Improbable Central, where players trade up their backpack and bandolier for bigger ones using gems (cigarettes). This copy calls functions that do not exist and would not run as is.

## What it does
- Adds "The Luggage Hut" to the village market nav, only when the player is in "Improbable Central" (hook condition).
- Sharon describes three backpacks (20/40/80 kg, 10/50/100 cigarettes) and three bandoliers (5/7/10 kg, 10/50/100 cigarettes) and offers 60% of the current carrier's `invshop_price` as trade-in.
- Buying (`backpack2`–`backpack4`, `bandolier2`–`bandolier4`): if gems plus trade-in cover the price and the player does not already have that exact item, the old carrier is deleted, the new one given, and gems adjusted by trade-in minus price. Logged with `debuglog`.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – nav, conditional on location "Improbable Central".

## Database & files
None of its own. II core item functions `has_item`, `give_item`, `delete_item` (not in this repo).

## Notes
- Calls `iitems_get_item_setting()`, which is not defined anywhere in this repo (fatal error on buy), and passes an array as the property name to `iitems_has_property()`, which returns false, so the `foreach` over the current backpack/bandolier warns and trade-in is 0. The intended `iitems_get_items_with_prefs` is commented out.
- Prices shown in the text are hard-coded; real prices come from each item's `invshop_price`.
- Location name "Improbable Central" is specific to Improbable Island.
