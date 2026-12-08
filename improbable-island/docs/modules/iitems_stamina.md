# IItems - Stamina

`improbable-island/modules/iitems_stamina.php` · **Category:** IItems · **Version:** 2009-06-16 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs `iitems` and `staminasystem`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Extension for `iitems` that adds or removes Stamina (from II's `staminasystem`) when an item is used.

## What it does
- An item with `stamina_add` calls `addstamina(stamina_add)`; otherwise an item with `stamina_remove` calls `removestamina(stamina_remove)`.
- Adds a help line to the IItems superuser editor (which mentions only `stamina_add`).

## Settings
None.

## Player preferences
None.

## Hooks
- `iitems-use-item` – stamina change.
- `iitems-superuser` – editor help.

## Database & files
None. Uses `modules/staminasystem/lib/lib.php`.

## Notes
- Needs Improbable Island's `staminasystem`.
- The file's to-do list mentions stamina buffs and action support that were never added.
