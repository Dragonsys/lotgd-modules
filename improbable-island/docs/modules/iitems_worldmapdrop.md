# IItems: Drop IItems on World Map

`improbable-island/modules/iitems_worldmapdrop.php` · **Category:** IItems · **Version:** 2009-11-09 · **Author:** Dan Hall
**Requires:** None declared (needs `iitems` and II's `worldmapen`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets players drop IItems (typically logs and stone) on a world map square and anyone passing that square pick them up. As written it allows items to be duplicated.

## What it does
- **Dropping**: when the inventory is opened from the world map, items with `dropworldmap` get links to drop one, half (if more than 2) or all (if more than 1). The items are removed from the inventory and their count is added to the square in the `iitemsquares` setting.
- **Picking up**: on a world map square that holds items, the player sees "Pick up X", plus "half" (if more than 2) and "all" (if more than 1), and a text listing what lies there (using the item's `plural`). Picked items are given with `iitems_give_item()`.
- Players with no dragon kills and below level 10 get a hint that logs and stone are only useful for building dwellings (Land Claim stake, 100 cigarettes in Improbable Central).

## Settings
| Setting | Description | Default |
|---|---|---|
| iitemsquares | World map squares and their items (view only) | array() |

## Player preferences
None.

## Hooks
- `iitems-inventory` – drop links on each item.
- `iitems-show-inventory` – performs the drop.
- `worldnav` – pick-up handling and navs (uses the x/y/z array II's worldmapen passes to this hook).
- `iitems-superuser` – registered but not handled.

## Database & files
None. All dropped items live in the `iitemsquares` module setting.

## Notes
- **Duplication**: the `iitems` inventory page shows the inventory, then runs `iitems-show-inventory` (the drop), then shows the inventory again. The drop link for an item is added to the allowed navs before the item is dropped, so after a single drop the same link is still valid. Clicking it again calls `iitems_discard_item()` on a key that no longer exists (nothing is removed) but still adds 1 to the square, which can be picked up. Repeating this creates items from nothing.
- "Pick up all" prints `$$squares[...]` (variable-variable typo), so the count in the message is blank.
- Read-modify-write of the shared setting is not locked; two players picking up at once can both get the same items.
- `worldnav` relies on II's worldmapen passing coordinates in the hook arguments; stock worldmapen does not.
- `run()` only calls `page_footer()` without a header.
