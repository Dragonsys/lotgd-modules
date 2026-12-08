# IItems - Test Extension

`improbable-island/modules/iitemstestextension.php` · **Category:** IItems · **Version:** 20090503 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (extension for `iitems`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A developer test module showing how to extend `iitems` through its hooks. Not meant for a live server.

## What it does
- On give: copies the master `power` value to the player's item; items with `donotadd` are blocked (`blockadd`).
- On use: counts uses (`usecount`) and lowers `power` by 1.
- In the inventory: shows "You have used this item N times" and "Power: N points".
- In the village: prints "You can use your X here..." for every item with `villagehooknav`.

## Settings
None.

## Player preferences
None.

## Hooks
- `iitems-give-item`, `iitems-use-item`, `iitems-inventory` – the test behaviour above.
- `village` – lists village-usable items.
- `forest` – registered, does nothing.

## Database & files
None.

## Notes
- Example code only; enabling it adds the village messages and the use counter to every item.
