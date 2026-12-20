# Dwellings Cost Wood

`classic-lotgd/dwcostwood.php` · **Category:** Dwellings · **Version:** 5.01 · **Author:** Sixf00t4, DaveS upgrade
**Requires:** dwellings 20051118, lumberyard 5.0 (by DaveS)
**Source:** Dwellings__dwcostmaterials0.zip from dragonprime-reborn.ca

## Summary
Adds wood from the `lumberyard` module as an extra building cost for Dwellings. Each dwelling type gets its own wood price.

## What it does
- Adds a "Wood" field to the Dwellings payment form and lists the remaining wood owed alongside gold and gems.
- When the player pays, the amount typed is checked against the wood they hold (the `squares` entry in the `lumberyard` module's `allprefs` pref) and against what is still owed. Valid payments are subtracted from the player and added to the dwelling's `woodspent` object pref.
- The dwelling is not marked fully paid until `woodspent` reaches the type's `woodcost`.
- The price per type is set in the Dwellings editor (dwelling type object prefs).

## Settings
None.

## Player preferences
None. Object prefs:

| Preference | Description | Default |
|---|---|---|
| woodspent (per dwelling) | How much wood has been spent on this dwelling | 0 |
| woodcost (per dwelling type) | How much wood this type costs | 5 |

## Hooks
- `dwellings-pay-costs` – shows the wood still owed.
- `dwellings-pay-input` – adds the input field (`paidwood`).
- `dwellings-buy-valuecheck` – rejects payments above holdings or above what is owed.
- `dwellings-buy-setup` – records the payment and deducts the wood.

## Database & files
Uses `module_objprefs` and the `lumberyard` module's `allprefs` pref.

## Notes
- POSTed amounts are cast with `abs((int))`, so negative input is turned positive.
- Because the default cost applies to every type, installing this makes every dwelling type require 5 wood squares unless the admin changes it per type.
- One of five near-identical modules (copper, iron, mithril, stone, wood) from the same archive.
