# Drink DK Requirement

`modules/drinksreq.php` · **Category:** Inn · **Version:** 1.0 · **Author:** Iori
**Requires:** drinks (Exotic Drinks module, distributed with core)
**Source:** drinksreq.zip from dragonprime-reborn.ca

## Summary
Lets the admin restrict individual Exotic Drinks to a range of dragon kills.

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
