# IItems - Session Vars

`improbable-island/modules/iitems_session_vars.php` · **Category:** IItems · **Version:** 20090523 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (extension for `iitems`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Extension for `iitems` that lets an item change basic character values (gold, gems, experience, HP and so on) when used.

## What it does
- When an item is used, these item properties are added to the matching account field (negative values subtract): `playergold`, `playerexperience`, `playergoldinbank`, `playerhitpoints`, `playergems`, `playerturns`, `playercharm`, `playerplayerfights`, `playerdeathpower`.
- Afterwards all of these fields are clamped at 0, and hitpoints are capped at max hitpoints.
- Adds help text to the IItems superuser editor.

## Settings
None.

## Player preferences
None.

## Hooks
- `iitems-use-item` – applies the changes.
- `iitems-superuser` – editor help.

## Database & files
None.

## Notes
- Works with stock hooks; could run on a stock server with `iitems`.
- The clamping runs on every item use, not only for items with these properties (harmless).
- HP is capped at max, so items cannot overheal.
