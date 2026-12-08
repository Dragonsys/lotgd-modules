# City Preferences Addon (Improbable Island version)

`improbable-island/modules/cityprefs.php` · **Category:** General · **Version:** 20070417 · **Author:** Sixf00t4
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Gives each town an id in a `cityprefs` table so other modules can store per-city preferences (`prefs-city`, object type `city`). This is Improbable Island's copy of the module in the main collection. Its helper functions were moved into Improbable Island core (`lib/cityprefs.php`, not in this repository), so it will not load on stock 1.1.x unless that file is supplied or `cityprefs/lib.php` is restored from the main collection.

## What it does
- **Install:** creates `cityprefs` and, on first install, adds one row for the default village and one for each town reported by `validlocation`, recording which module owns each town.
- **City editor** (`runmodule.php?module=cityprefs&op=su`): list of cities with an Edit link; auto-add new cities; per city, edit the `prefs-city` values of any module, rename the city or its owning module, or delete it (deleting removes the table row only).
- In this version the `superuser` and `changesetting` hooks are not registered, so there is no grotto link and renaming a village does not update the table.

## Settings
None.

## Player preferences
None.

## Hooks
None registered (handlers for `changesetting` and `superuser` exist but are commented out of the installer).

## Database & files
- Creates table `cityprefs` (cityid, module, cityname).
- `cityprefs/lib.php` only does `require_once("lib/cityprefs.php")` (Improbable Island core), which should provide `get_cityprefs_cityid()`, `get_cityprefs_cityname()` and `get_cityprefs_module()`.

## Notes
- Differences from the main collection's `modules/cityprefs.php`: the two hooks are commented out, uninstall no longer drops the table or the city object prefs, install uses `xaddslashes()`, and the lookup functions live in core.
- Without the grotto link the editor is only reachable if another page links to it. The run function has no superuser check of its own.
- `editcity2` puts the POSTed city and module names into SQL without escaping (admin-only page).
- Uses `each()`, removed in PHP 8.
- Required by worldmapen, titans, turretdefense, vendingmachine and worldmapwn in this collection.
