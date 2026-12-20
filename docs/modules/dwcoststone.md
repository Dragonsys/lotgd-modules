# Dwellings Cost Stone

`classic-lotgd/dwcoststone.php` · **Category:** Dwellings · **Version:** 5.01 · **Author:** Sixf00t4, DaveS upgrade
**Requires:** dwellings 20051118, quarry 5.0 (by DaveS)
**Source:** Dwellings__dwcostmaterials0.zip from dragonprime-reborn.ca

## Summary
Adds stone from the `quarry` module as an extra building cost for Dwellings. Each dwelling type gets its own stone price.

## What it does
- Adds a "Stone" field to the Dwellings payment form and lists the remaining stone owed alongside gold and gems.
- When the player pays, the amount typed is checked against the stone they hold (the `blocks` entry in the `quarry` module's `allprefs` pref) and against what is still owed. Valid payments are subtracted from the player and added to the dwelling's `stonespent` object pref.
- The dwelling is not marked fully paid until `stonespent` reaches the type's `stonecost`.
- The price per type is set in the Dwellings editor (dwelling type object prefs).

## Settings
None.

## Player preferences
None. Object prefs:

| Preference | Description | Default |
|---|---|---|
| stonespent (per dwelling) | How much stone has been spent on this dwelling | 0 |
| stonecost (per dwelling type) | How much stone this type costs | 5 |

## Hooks
- `dwellings-pay-costs` – shows the stone still owed.
- `dwellings-pay-input` – adds the input field (`paidstone`).
- `dwellings-buy-valuecheck` – rejects payments above holdings or above what is owed.
- `dwellings-buy-setup` – records the payment and deducts the stone.

## Database & files
Uses `module_objprefs` and the `quarry` module's `allprefs` pref.

## Notes
- POSTed amounts are cast with `abs((int))`, so negative input is turned positive.
- Because the default cost applies to every type, installing this makes every dwelling type require 5 stone blocks unless the admin changes it per type.
- One of five near-identical modules (copper, iron, mithril, stone, wood) from the same archive.
