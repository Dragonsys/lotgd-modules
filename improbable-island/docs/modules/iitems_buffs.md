# IItems - Buffs

`improbable-island/modules/iitems_buffs.php` · **Category:** IItems · **Version:** 20090523 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (extension for `iitems`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Extension for the `iitems` module: lets an item definition apply a standard LotGD buff when the item is used, with no extra code.

## What it does
- When an item with `usebuff` set is used, a buff named after the item ID is built from the item's `buff*` properties and applied with `apply_buff()`.
- Supported properties: `buffname`, `buffrounds` (default 0), `buffwearoffmsg`, `buffstartmsg`, `buffeffectmsg`, `buffnodmgmsg`, `buffeffectfailmsg`, `buffatkmod` (default 1), `buffdefmod` (default 1), `buffinvulnerable`, `buffexpireafterfight`, `buffregen`, `buffminioncount`, `buffminbadguydamage`, `buffmaxbadguydamage`, `buffmingoodguydamage`, `buffmaxgoodguydamage`, `bufflifetap`, `buffdamageshield`, `buffbadguydmgmod`, `buffbadguyatkmod`, `buffbadguydefmod` (the last three default to 1). Newlines are stripped from the values.
- Adds a help paragraph to the IItems superuser editor.

## Settings
None.

## Player preferences
None.

## Hooks
- `iitems-use-item` – builds and applies the buff.
- `iitems-superuser` – editor help text.

## Database & files
None.

## Notes
- Needs only the `iitems` module; would work on a stock server together with it.
- Uses `each()`, removed in PHP 8.0 (fatal there).
- With `buffrounds` unset the buff gets 0 rounds, which effectively does nothing; item designers must set it.
