# Dwellings Cost Site Points

`classic-lotgd/dwellingscostsp.php` · **Category:** Dwellings · **Version:** 20051218 · **Author:** Sixf00t4
**Requires:** dwellings 20051118
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
Lets dwelling types cost donation (site) points in addition to gold and gems.

## What it does
- Adds a "Site Points" field to the Dwellings payment form and shows the points still owed.
- A payment is accepted if it does not exceed the player's unspent donation points (`donation` − `donationspent`) or what is still owed; it is added to `donationspent` and to the dwelling's `spspent`.
- The dwelling is not finished until `spspent` equals the type's `spcost`.

## Settings
None.

## Player preferences
None. Object prefs:

| Preference | Description | Default |
|---|---|---|
| spspent (per dwelling) | Site points spent on this dwelling | 0 |
| spcost (per dwelling type) | Site points this type costs | 5 |

## Hooks
- `dwellings-pay-costs`, `dwellings-pay-input`, `dwellings-buy-valuecheck`, `dwellings-buy-setup`.

## Database & files
Uses `module_objprefs`.

## Notes
The default of 5 points applies to every dwelling type once installed, so players without donation points cannot complete any dwelling until the admin sets `spcost` to 0 for the types that should be free.
