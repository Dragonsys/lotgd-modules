# Dwellings Cost Dragon Egg Points

`classic-lotgd/dwellingscostde.php` · **Category:** Dwellings · **Version:** 1.0 · **Author:** Sixf00t4, DaveS modification
**Requires:** dwellings 20051118, dragoneggs 1.0 (Dragon Eggs Expansion by DaveS)
**Source:** dragoneggs0.zip from dragonprime-reborn.ca

## Summary
Lets dwelling types cost Dragon Egg Points (from the Dragon Eggs expansion) in addition to gold and gems.

## What it does
- Adds a "Dragon Egg Points" field to the Dwellings payment form and shows the points still owed.
- A valid payment is subtracted from the player's `dragoneggs` pref in the `dragoneggpoints` module and added to the dwelling's `despent` object pref. The dwelling is not finished until `despent` equals the type's `decost`.
- The cost per type is set in the Dwellings editor; the default is 0 (no cost).

## Settings
None.

## Player preferences
None. Object prefs:

| Preference | Description | Default |
|---|---|---|
| despent (per dwelling) | Dragon egg points spent on this dwelling | 0 |
| decost (per dwelling type) | Dragon egg points this type costs | 0 |

## Hooks
- `dwellings-pay-costs`, `dwellings-pay-input`, `dwellings-buy-valuecheck`, `dwellings-buy-setup` – same pattern as the other Dwellings cost modules.

## Database & files
Uses `module_objprefs` and the `dragoneggpoints` module's prefs.

## Notes
- **Bug:** the "do you have enough points" check compares against the undefined `$paidse` instead of `$paidde`, so it never blocks. A player can pay with points they do not have (the POSTed amount is only capped by what is still owed), driving their point balance negative.
- Requires `dragoneggs` but reads its points from the `dragoneggpoints` module.
