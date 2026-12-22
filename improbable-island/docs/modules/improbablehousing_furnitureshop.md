# Improbable Housing: Furniture Shop

`improbable-island/modules/improbablehousing_furnitureshop.php` · **Category:** Housing · **Version:** 2010-11-29 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs improbablehousing and the II item system)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Cadfael's Furniture: a shop in Improbable Central that sells sleeping furniture for Improbable Housing dwellings and lets players rename and re-describe the furniture. Placed furniture turns a dwelling sleep slot into a better one. It only works with improbablehousing and Improbable Island's item functions.

## What it does
- **Village nav** "Cadfael's Furniture" (market section), only in the town Improbable Central (hook condition).
- **Shop list**: every item that has the item setting `furniture`, sorted by `goldcost`, with image, description, weight and price (gold "Requisition" and/or gems "Cigarettes"). Items the player can afford get a Buy link, then a confirm step; buying deducts the price and gives the item.
- **Custom furniture**: for furniture the player owns, enter a new title (max 25 characters, backticks stripped) and a description (colour codes allowed, newlines become `` `n ``). Cost: 5 gems + 1 per 50 characters of description. On payment the item's `sleepslot_name`, `sleepslot_desc`, `verbosename` and `description` prefs are changed.
- **Putting furniture down**: on the improbablehousing sleep screen, an owner or master-key holder sees "Put down <item>" for each furniture item they carry. Doing so overwrites that sleep slot's stamina bonus, name, description and multi-capacity flag from the item's prefs (`sleepslot_stamina`, `sleepslot_name`, `sleepslot_desc`, `sleepslot_multicapacity`) and uses up the item.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – shop nav in Improbable Central (conditional hook).
- `improbablehousing_sleepslot` – "Put down furniture" navs for owners/master keys.

## Database & files
No tables of its own. Item images are expected in `images/items/`. Furniture items themselves must be defined in the II item system.

## Notes
- Needs improbablehousing (its lib functions and sleep-slot hook) and II core item functions not in this repo: `get_items_with_settings`, `get_items_with_prefs`, `get_item_setting`, `get_item_pref`, `set_item_pref`, `give_item`, `use_item`.
- An item priced only in gems is displayed as "0 Cigarettes" (the else branch prints `goldcost`).
- The purchase and customisation confirm steps do not check the player's gold or gems again; the links are only offered when the player can afford them.
- Defines a global function `sortbyprice()`, which can collide with another module using the same name.
- The custom title is written into a form `value='...'` attribute unescaped, so a title containing a single quote breaks the form field.
