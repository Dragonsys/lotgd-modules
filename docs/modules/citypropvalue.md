# City Property Values

`classic-lotgd/citypropvalue.php` · **Category:** Dwellings · **Version:** 20051220 · **Author:** Sixf00t4
**Requires:** dwellings 20051118
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
Makes dwellings cost more (or less) depending on the city they are built in, through per-city gold and gem multipliers.

## What it does
- When a player checks the price of or pays for a dwelling, the gold and gem costs are multiplied by the current city's `goldchange` and `gemchange` and rounded.
- Multipliers are set per city in the cityprefs editor.

## Settings
None.

## Player preferences
None.

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| goldchange | Multiplier for dwelling gold cost | 1 |
| gemchange | Multiplier for dwelling gem cost | 1 |

## Hooks
- `dwellings-buy-valuecheck`: adjusts the displayed/required cost.
- `dwellings-pay-costs`: adjusts the amount paid.

## Database & files
Module objprefs; uses `modules/cityprefs/lib.php`.

## Notes
- The multipliers are integers, so only whole multiples (or 0 for free) are possible.
- Needs the cityprefs module even though only dwellings is listed in `requires`.
