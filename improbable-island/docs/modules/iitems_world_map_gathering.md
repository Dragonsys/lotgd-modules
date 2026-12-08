# IItems - World Map Materials Gathering

`improbable-island/modules/iitems_world_map_gathering.php` · **Category:** IItems · **Version:** 2009-11-25 · **Author:** Dan Hall
**Requires:** None declared (needs `staminasystem`, II's `worldmapen`, `iitems` and II's core item functions)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets players chop wood in forest squares and break stone in mountain squares on the world map, for building dwellings (`improbablehousing`). Each attempt costs stamina and can fail badly when the player is tired.

## What it does
- On a world map square of terrain "Forest", for each tree-chopping tool the player owns, navs to cut wood once, ×5 or ×10. On "Mount" terrain, the same for stone with rock-breaking tools.
- Each attempt runs the "Logging" or "Stonecutting" stamina action, then rolls 0–99:
  - below current stamina %: success, gives a `wood` or `stone` item and uses the tool (`use_item(tool, "logging"/"stonecutting")`); level-ups are announced;
  - below the stamina "red" threshold: wasted effort ("matchsticks"/"gravel");
  - otherwise: the tree or a rock falls on the player. The batch stops, and the player dies (HP 0, gold 0, `alive` 0), is placed at worldmapen's `lastCity`, and sent to the shades ("FailBoat").
- After a non-fatal batch the gathering navs are shown again, plus inventory and map return.

## Settings
None.

## Player preferences
None.

## Hooks
- `worldnav` – shows gathering navs on suitable terrain.

## Database & files
No own tables. Installs stamina actions "Logging" and "Stonecutting" (class Building). Uses `modules/worldmapen/lib.php` (`worldmapen_getTerrain`) and II core item functions `give_item`, `use_item`, `get_items_with_prefs` (not in this repo).

## Notes
- The forest branch fetches tools with `iitems_get_item_details("treechopping")` (one item named "treechopping"), while the mountain branch uses II core `get_items_with_prefs("rockbreaking")`; the forest branch is likely broken in this copy.
- Uninstall does not remove the two stamina actions.
- Dying here takes all gold on hand.
