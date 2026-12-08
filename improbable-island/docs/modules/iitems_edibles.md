# IItems - Edible IItems

`improbable-island/modules/iitems_edibles.php` · **Category:** IItems · **Version:** 20090523 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs `iitems` and `staminafood`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Extension for `iitems` that makes food items affect the `staminafood` hunger system (fat, nutrition, fullness).

## What it does
- When an item with `edible` set is used:
  - if the player's `fullness` is 100 or more, they refuse to eat and the use is cancelled (`break_use_operation`), so the item is kept;
  - otherwise `fat`, `nutrition` and `fullness` in `staminafood` are increased by the item's `edibles_fat`, `edibles_nutrition` and `edibles_fullness`.
- After use, a line describes how full the player feels (below 0, 0–49, 50–99, 100+).
- Adds help text to the IItems superuser editor. Stamina gain itself is done by `iitems_stamina` (`stamina_add`).

## Settings
None.

## Player preferences
None.

## Hooks
- `iitems-use-item` (priority 1, runs early) – fullness check and stat changes.
- `iitems-use-item-after` – fullness message.
- `iitems-superuser` – editor help.
- `iitems-inventory` – registered but not handled.

## Database & files
None.

## Notes
- Depends on II's `staminafood` module prefs.
- When refusing, the hook unsets `master` and `player` before setting the cancel flag; this works because `iitems_use_item` checks only the flag.
