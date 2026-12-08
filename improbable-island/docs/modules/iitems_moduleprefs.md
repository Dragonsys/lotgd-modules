# IItems - ModulePrefs

`improbable-island/modules/iitems_moduleprefs.php` · **Category:** IItems · **Version:** 20090523 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (extension for `iitems`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Extension for `iitems` that lets an item set or increment any module pref when used, so items can work with modules that know nothing about IItems.

## What it does
- When an item with `modulepref` set is used, the pref named `modulepref` in module `modulepref_module` is either incremented by `modulepref_val` (`modulepref_type` = "increment") or set to it ("set").
- Example from the editor help: `availablestays` / `inncoupons` / increment / 5 gives five free inn stays.
- Adds help text to the IItems superuser editor.

## Settings
None.

## Player preferences
None.

## Hooks
- `iitems-use-item` – applies the pref change.
- `iitems-superuser` – editor help.

## Database & files
None.

## Notes
- Works with stock hooks; could run on a stock server with `iitems`.
- Prints `debug($args)` on every item use.
