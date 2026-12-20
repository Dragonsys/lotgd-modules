# Items System

`classic-lotgd/items.php` · **Category:** Gameplay · **Version:** 0.0.1 · **Author:** Stephen Kise
**Requires:** None
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
An early, unfinished skeleton of an item/inventory/bazaar system from Legend of the Blue Dragon. It defines table layouts but never creates them, and the only working code is a newday clean-up of two JSON prefs. Not usable as is.

## Resurrection compatibility
**Not planned for conversion.** An unfinished skeleton of an item system: it never creates its tables and has nothing players can use. The `inventory` module is the finished item system.

## What it does
- Nothing player-facing. No navs, shops or item use.
- On new day, it walks the `in_use` pref and trims the `items` pref (removes items not present, caps counts at the in-use amount).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| items | Array of items in the inventory (view only) | [] |
| in_use | Array of items currently being used (view only) | [] |

## Hooks
- `newday` – the prefs clean-up described above.
- `superuser` – registered, not handled.
- `footer-creatures` – registered, not handled (comment: "add drops to creatures").

## Database & files
`items_install()` builds descriptors for `items`, `inventory` and `bazaar` tables (JSON columns, which need MySQL 5.7+/MariaDB 10.2+), but never calls `synctable()`, so no tables are created.

## Notes
- The newday logic is inconsistent: it uses `in_array($item, $items)` (checks values) and then `$items[$item]` (keys), so it can unset valid items.
- `json_encode($items, true)` passes `true` as the flags argument; harmless but meaningless.
