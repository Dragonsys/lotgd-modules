# Dwellings Cost Copper

`classic-lotgd/dwcostcopper.php` · **Category:** Dwellings · **Version:** 5.01 · **Author:** Sixf00t4, modified by DaveS
**Requires:** dwellings 20051118, metalmine 5.0 (by DaveS)
**Source:** Dwellings__dwcostmaterials0.zip from dragonprime-reborn.ca

## Summary
Adds copper from the `metalmine` module as an extra building cost for Dwellings. Each dwelling type gets its own copper price.

## What it does
- Adds a "Copper" field to the Dwellings payment form and lists the remaining copper owed alongside gold and gems.
- When the player pays, the amount typed is checked against the copper they hold (the `metal2` entry in the `metalmine` module's `allprefs` pref) and against what is still owed. Valid payments are subtracted from the player and added to the dwelling's `copperspent` object pref.
- The dwelling is not marked fully paid until `copperspent` reaches the type's `coppercost`.
- The price per type is set in the Dwellings editor (dwelling type object prefs).

## Settings
None.

## Player preferences
None. Object prefs:

| Preference | Description | Default |
|---|---|---|
| copperspent (per dwelling) | How much copper has been spent on this dwelling | 0 |
| coppercost (per dwelling type) | How much copper this type costs | 2500 |

## Hooks
- `dwellings-pay-costs` – shows the copper still owed.
- `dwellings-pay-input` – adds the input field (`paidcopper`).
- `dwellings-buy-valuecheck` – rejects payments above holdings or above what is owed.
- `dwellings-buy-setup` – records the payment and deducts the copper.

## Database & files
Uses `module_objprefs` and the `metalmine` module's `allprefs` pref.

## Notes
- POSTed amounts are cast with `abs((int))`, so negative input is turned positive.
- Because the default cost applies to every type, installing this makes every dwelling type require 2500 grams of copper unless the admin changes it per type.
- One of five near-identical modules (copper, iron, mithril, stone, wood) from the same archive.
