# Dwellings Cost Iron

`classic-lotgd/dwcostiron.php` · **Category:** Dwellings · **Version:** 5.01 · **Author:** Sixf00t4, modified by DaveS
**Requires:** dwellings 20051118, metalmine 5.0 (by DaveS)
**Source:** Dwellings__dwcostmaterials0.zip from dragonprime-reborn.ca

## Summary
Adds iron from the `metalmine` module as an extra building cost for Dwellings. Each dwelling type gets its own iron price.

## What it does
- Adds a "Iron" field to the Dwellings payment form and lists the remaining iron owed alongside gold and gems.
- When the player pays, the amount typed is checked against the iron they hold (the `metal1` entry in the `metalmine` module's `allprefs` pref) and against what is still owed. Valid payments are subtracted from the player and added to the dwelling's `ironspent` object pref.
- The dwelling is not marked fully paid until `ironspent` reaches the type's `ironcost`.
- The price per type is set in the Dwellings editor (dwelling type object prefs).

## Settings
None.

## Player preferences
None. Object prefs:

| Preference | Description | Default |
|---|---|---|
| ironspent (per dwelling) | How much iron has been spent on this dwelling | 0 |
| ironcost (per dwelling type) | How much iron this type costs | 1500 |

## Hooks
- `dwellings-pay-costs` – shows the iron still owed.
- `dwellings-pay-input` – adds the input field (`paidiron`).
- `dwellings-buy-valuecheck` – rejects payments above holdings or above what is owed.
- `dwellings-buy-setup` – records the payment and deducts the iron.

## Database & files
Uses `module_objprefs` and the `metalmine` module's `allprefs` pref.

## Notes
- POSTed amounts are cast with `abs((int))`, so negative input is turned positive.
- Because the default cost applies to every type, installing this makes every dwelling type require 1500 grams of iron unless the admin changes it per type.
- One of five near-identical modules (copper, iron, mithril, stone, wood) from the same archive.
