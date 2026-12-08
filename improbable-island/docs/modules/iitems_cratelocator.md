# IItems - Crate Locator

`improbable-island/modules/iitems_cratelocator.php` · **Category:** IItems · **Version:** 2009-09-30 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs `iitems`, `iitemcrates`, `worldmapen`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Gives the `cratelocator` IItem its effect: it tells the player how many supply crates are within 5 squares.

## What it does
- When an item with ID `cratelocator` is used, it reads the `crates` setting of `iitemcrates` and the player's `worldXYZ` position from `worldmapen`, and prints how many crates lie within ±5 squares on X and Y.
- Whether the item is used up depends on its `destroyafteruse` property in the item editor.

## Settings
None.

## Player preferences
None.

## Hooks
- `iitems-use-item` – the locator effect.
- `worldnav` – registered but not handled (does nothing).

## Database & files
None.

## Notes
- Very similar to the Crate Sniffer in `iitems_catcher` (radius 3).
- Reads `get_module_setting("crates")` from its own module first (always empty) and then overwrites it with the real one; harmless leftover.
- The square check ignores the map level (Z).
