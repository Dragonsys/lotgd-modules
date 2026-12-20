# Inventory Basic System

`classic-lotgd/inventory.php` · **Category:** Inventory · **Version:** 2.0 · **Author:** Christian Rutsch
**Requires:** None (needs the itemsystem libraries `lib/itemhandler.php` and `lib/itemeffects.php`)
**Source:** itemsystem.zip from dragonprime-reborn.ca

## Summary
The core of Christian Rutsch's item system: database tables for items, player inventories and item buffs, an admin Item Editor, and hooks that let items be used from the forest, village, shades, training ground, fight menu and at new day. Shops and other modules (basicitemshop, inventorypopup, inv_statvalues, etc.) build on it.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** Using items from the fight menu is impossible in forest and dragon fights; other item uses work. Details: Registers `fightnav-specialties`/`apply-specialties` (inventory/install.php:92-93) for in-fight item use. Same core limits as above: lib/fightnav.php:51-56, forest.php:27-29, lib/forest_combat.php:96, lib/dragon_combat.php:145, lib/specialty_combat.php:21-31. Village, forest menu, shades, training and new-day uses are unaffected. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- **Item Editor** (Grotto, Edit Users permission): create/edit items (class, name, description, gold/gem value, weight, droppable, min level/DK, buff, charges, custom nav link, hidden flag, PHP effect code `execvalue` with activation text, activation places, find/lose/DK-lose chances, sellable/buyable, unique per server/player, equippable and slot), set other modules' item object prefs, list and delete items (also removes them from all inventories), "take" an item for testing, and create/edit/list/delete item buffs.
- **Using items:** items flagged for an activation place show under an "Items" nav section in the forest, village, shades and training ground, and in the fight menu. Activating applies the item's buff and/or runs its `execvalue` effect, then uses one charge or removes the item. Items flagged for "Newday" activate automatically each new day.
- **Dragon kill:** each item is destroyed with its `dkloosechance`.
- **Battle defeat:** intended to damage items with `loosechance`, but the code only collects them and never removes anything.
- **Character deletion:** the player's inventory rows are deleted.
- **Inventory view:** `runmodule.php?module=inventory&user=N&login=X` lists a player's items, with drop links for the owner (if items are droppable) or admins.
- Provides a `showformextensions` "item" field type (item dropdown) for other modules' settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| sellgold | Gold returned when selling an item (percent) | 66 |
| sellgems | Gems returned when selling an item (percent) | 66 |
| limit | Maximum items a user can carry (0 = unlimited) | 0 |
| weight | Maximum weight a user can carry (0 = unlimited) | 0 |
| droppable | Items are droppable | 1 |
| withcharstats | Enable the charstat inventory popup (beta) | 0 |

## Player preferences
None.

## Hooks
- `superuser` – Item Editor nav.
- `dragonkill` – DK item loss.
- `battle-defeat` – (non-functional) item damage.
- `delete_character` – deletes inventory.
- `fightnav-specialties` / `apply-specialties` – item use in battle.
- `newday` – newday-activated items.
- `forest`, `village`, `shades`, `footer-train` – item navs.
- `showformextensions` – "item" form field.

Handler files also exist for `bioinfo`, `charstats` and `footer-prefs` (View Inventory links, charstat popup) but those hooks are never registered, so `withcharstats` has no effect.

Hooks it fires: `equip-item`, `unequip-item` (charstat page), `inventory-changereturn` (via itemhandler).

## Database & files
- Tables `item`, `inventory`, `itembuffs` (synctable). Uninstall builds a DROP statement but never runs it, so the tables remain.
- Hook code in `modules/inventory/dohook/hook_<name>.php`, page code in `modules/inventory/run/case_<op>.php`, install/uninstall in `modules/inventory/`.
- Requires `lib/itemhandler.php` and `lib/itemeffects.php` from the itemsystem package (not under this module's folder; a copy is in `modules/basicitemshop/lib/`).

## Notes
- **Admin code execution:** item `execvalue` is PHP that `get_effect()` runs with `eval()`. Anyone with Edit Users permission can run arbitrary PHP on the server via the Item Editor.
- The editor run pages do not check superuser rights themselves; they rely on the Grotto nav. Editor ids go into SQL unescaped (admin only).
- **Equip bug (charstat page):** equipping selects all equipped items in the same slot *for every player* (no user filter), sets them all to unequipped and fires `unequip-item` for each, so with inv_statvalues the current player loses those items' stats. The same code is in inventorypopup.
- `case_charstat.php` uses `define("OVERRIDE_FORCED_NAV")` inside the run, which is too late to have any effect, and its charstat nav is added as a header rather than a link.
- `case_charstat.php` declares `inventory_showform()`, which inventorypopup also declares; running it with inventorypopup active is a "cannot redeclare" fatal error.
- Uses `each()` (removed in PHP 8).
