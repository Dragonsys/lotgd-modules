# Drink DK Requirement

`classic-lotgd/drinksreq.php` · **Category:** Inn · **Version:** 1.0 · **Author:** Iori
**Requires:** drinks (Exotic Drinks module, distributed with core)
**Source:** drinksreq.zip from dragonprime-reborn.ca

## Summary
Lets the admin restrict individual Exotic Drinks to a range of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Its only settings are per-drink values (the `mindk` and `maxdk` drink object preferences). Resurrection's drinks editor refuses to save drink object preferences (`modules/drinks/misc_functions.php` answers "No supported drink object preferences"), and `resurrection_object_types()` in `lib/typed_editor.php` lists only mounts, creatures and companions ("Drinks object editing remains disabled"). The limits stay 0, so the module can never restrict a drink.

## What it does
Adds two fields to each drink in the drinks editor. When the inn's drink list is built, any drink whose minimum DK is above the player's DK count, or whose (non-zero) maximum DK is below it, has its buy link blocked.

## Settings
None.

## Player preferences
None. Per-drink object prefs (`prefs-drinks`):

| Preference | Description | Default |
|---|---|---|
| mindk | Minimum DK required to purchase this drink | 0 |
| maxdk | Maximum DK before this drink is unavailable (0 = no limit) | 0 |

## Hooks
- `drinks-check` – blocks `runmodule.php?module=drinks&act=buy&id=N` when out of range.

## Database & files
Uses `module_objprefs` for the drinks.

## Notes
The drink still shows in the list; only its link is blocked.
