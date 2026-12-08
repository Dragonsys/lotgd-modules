# IItems

`improbable-island/modules/iitems.php` · **Category:** IItems · **Version:** 20090503 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Improbable Island's first (2009) inventory system: a table of item definitions, a per-player inventory stored in a module pref, an inventory page, item use in and out of fights, and a superuser item editor. Many `iitems_*` modules extend it through hooks. It needs only stock hooks and could run on stock core, but later II code moved to a core item system (`has_item`, `give_item`, `items_player` table) and several modules in this batch mix the two.

## What it does
- **Inventory link**: adds "Show Inventory" under an Inventory heading in the village, the forest and (with worldmapen) the world map. The page lists each carrier (items of type `inventory`, such as a backpack or bandolier, plus a virtual "Mount" carrier when mount accessories exist) and the items inside it, with image, quantity, description and links:
  - **Use this item** – shown when the item's `villagehooknav` / `foresthooknav` / `worldnavhooknav` flag matches where the player came from, unless a hook sets `blockuse`.
  - **Discard this item** – unless the item has `cannotdiscard`.
  - **Transfer to another carrier** – between carriers, respecting `blocktransfer`, `allowtransfer`, `blockcarrier_<name>`, `fightnav` (only fight items go into the `fight` carrier) and hard weight limits computed by `iitems_weightandmass`.
- **In fights**: items with `fightnav` appear as "Use Items" navs in the fight menu (only items in the `fight` carrier if the `fightinventory` setting is on). Using one runs `iitems-use-item` hooks.
- **New day**: every item with `useatnewday` set (in the master definition) is used automatically.
- **Dragon kill**: the inventory is wiped except items with `dkpersist`.
- **Item types**: `normal` items stack with a quantity; `special` items are separate copies numbered by instance; `inventory` items are carriers stored under their `inventorylocation` key.
- **Use**: `iitems_use_item()` fires `iitems-use-item` (other modules add effects; `break_use_operation` cancels, `destroynow` destroys), shows `usetext`, removes the item if `destroyafteruse`, then fires `iitems-use-item-after`.
- **Superuser Item Editor** (grotto link, only for players whose `superuser` pref is 1): table of all items with every property, and actions Edit (free key/value pairs, ten new slots per save; help text from `iitems-superuser` hooks), Give (to yourself), Copy (under a new local name), Delete (with confirmation) and Create.

## Settings
| Setting | Description | Default |
|---|---|---|
| fightinventory | Use a separate inventory for items usable in forest fights (needs iitems_weightandmass and staminasystem) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| items | The player's serialized item array (view only) | array() |
| superuser | Player has Item Editor access | 0 |

## Hooks
- `superuser` – "Item Editor" link for players with the `superuser` pref.
- `village`, `forest`, `worldnav` – "Show Inventory" nav.
- `fightnav-specialties` – adds usable fight items to the fight menu.
- `apply-specialties` – uses the chosen item when `skill=iitems`.
- `dragonkill` – drops non-`dkpersist` items.
- `newday` – uses `useatnewday` items.

Hooks it provides for other modules: `iitems-give-item`, `iitems-use-item`, `iitems-use-item-after`, `iitems-inventory-top`, `iitems-inventory`, `iitems-inventory-intercept` (old display only), `iitems-show-inventory`, `iitems_inventory_from`, `iitems-superuser`.

## Database & files
- Creates table `iitems` (`id`, `localname`, `data` = serialized property array).
- Player inventories are serialized in the `items` module pref.
- `modules/iitems/lib/lib.php` – inventory functions (`iitems_get_player_inventory`, `iitems_give_item`, `iitems_has_item`, `iitems_get_item`, `iitems_has_property`, `iitems_use_item`, `iitems_discard_item`, `iitems_discard_all_items`, `iitems_transfer_item`, `iitems_show_inventory`, `iitems_show_inventory_new`, `iitems_show_fight_items`).
- `modules/iitems/lib/superuser.php` – the item editor.
- Item images are expected in `images/iitems/` (not included).

## Notes
- The install's table descriptor for `localname` is written as `'localname'=>array('localname'=>'name', ...)` (keys swapped, no `name` key), so `synctable` may not create the column correctly. Check the table after install.
- The editor's access check is only the grotto link (the `superuser` pref); the run op does not check it again. Editor SQL (create/copy local names from POST) is unescaped, but only reachable by editors.
- The editor's "export" and "import" ops use undefined variables and do nothing useful (no links point to them).
- The run function always shows the inventory after the op, so the editor pages also show the editor's own inventory, and `page_header` is called twice.
- `iitems_discard_item` and `iitems_discard_all_items`: when discarding a carrier, the loop that should move its contents to "main" modifies a copy, so items stay pointed at a carrier that no longer exists.
- `iitems_get_item()` uses an undefined `$invloc` and `$invloc = "all"` (assignment), so the location filter never works; `iitems_transfer_item()` passes an undefined `$newinventory`.
- `iitems_use_item($item, $userid=false, $invloc)` has a required parameter after an optional one (deprecated in PHP 8).
- See `iitems_worldmapdrop` for a duplication problem caused by the inventory being shown twice on one page.
