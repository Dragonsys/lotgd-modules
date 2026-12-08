# Items - World Map Materials Gathering

`improbable-island/modules/items_world_map_gathering.php` · **Category:** Items · **Version:** 2010-09-20 · **Author:** Dan Hall
**Requires:** None declared (needs worldmapen, staminasystem and II's items system)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets players cut wood in forest squares and break stone on mountain squares of the world map, using suitable tools from their inventory and stamina. The wood and stone feed Improbable Housing construction. Tired players risk failing, and very tired players can be killed. Tied to Improbable Island's world map, item and stamina systems.

## What it does
- On the world map (`worldnav`): on a **Forest** square, for each carried item with the item pref `treechopping`, a "Cut wood using <item>" nav with the Logging stamina cost; on a **Mount** square, for each item with `rockbreaking`, "Break stone using <item>" (Stonecutting).
- Carried-weight stamina buffs (`wlimit`) are suspended while gathering.
- Gathering performs the stamina action, then rolls 0–99:
  - Below the player's current stamina % (`get_stamina()`): success – gives one `wood` or `stone` item and calls `use_item` on the tool (which may wear it out), plus level-up messages.
  - Otherwise, below the red-zone stamina % (`get_stamina(0)`): a harmless failure ("matchsticks" / "gravel").
  - Otherwise: the player is killed (tree or rock falls on them) – HP 0, **all gold lost**, alive 0, location set to the last city visited (worldmapen `lastCity`), and sent to the shades.
- On success or harmless failure, the gathering navs are shown again with links to the inventory and back to the map.

## Settings
None.

## Player preferences
None.

## Hooks
- `worldnav` – gathering navs for the current terrain.

## Database & files
Installs staminasystem actions Logging and Stonecutting (class Building). No tables.

## Notes
- Needs worldmapen (`worldXYZ`, `lastCity`, `worldmapen_getTerrain`), staminasystem (actions, `get_stamina`, stamina buff suspension) and II core item functions (`get_items_with_prefs`, `give_item`, `use_item`) plus `inventory.php` from II core. Replaces the deprecated `improbablehousing/run/gather.php`.
- Uninstall does not remove the stamina actions.
- The death outcome wipes all gold on hand, which is harsher than a normal forest death.
