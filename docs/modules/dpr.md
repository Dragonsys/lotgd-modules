# Dread Pirate Roberts

`classic-lotgd/dpr.php` · **Category:** Multi Specials · **Version:** 1.01 · **Author:** Deedee, built with Module Builder by Lonny Luberts
**Requires:** None
**Source:** SEDD_DreadPirateRoberts0.zip from dragonprime-reborn.ca

## Summary
A short village/travel special: the Dread Pirate Roberts barrels through town, and a player who nods to him either receives a few gems or has to pay him gold.

## What it does
- Event on the travel road when `cities` is active (weight 100), otherwise in the village (weight 100).
- **Run in the other direction**: nothing happens.
- **Nod your head in passing**: with `chance`% (50) he gives 1–3 gems. Otherwise he takes gold equal to `baseperc`% (50%) of the stat chosen in `basestat` (default max hitpoints), up to all the gold on hand.

## Settings
| Setting | Description | Default |
|---|---|---|
| basestat | Stat to base the gold loss on (charm, max HP, dragon kills, attack, defence) | maxhitpoints |
| baseperc | Percent of that stat taken as gold (0–100) | 50 |
| chance | Percent chance for the good outcome (0–100) | 50 |

## Player preferences
None.

## Hooks
- Event hook `travel` – chance 100 if `cities` is active.
- Event hook `village` – chance 100 if `cities` is not active.

## Database & files
None.

## Notes
- The "Dragonkills" option is stored as `dragonKills` (capital K), which is not an account field, so choosing it means he never takes any gold.
- The good-outcome roll is 0–100 against `chance`, so it is slightly above the configured percentage.
