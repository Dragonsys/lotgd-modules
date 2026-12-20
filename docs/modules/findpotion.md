# Find Potion

`classic-lotgd/findpotion.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Peter Corcoran
**Requires:** None
**Source:** findpotion.zip from dragonprime-reborn.ca

## Summary
A forest/travel event where the player trips over a small bottle and can drink it: either a charm boost or the loss of half their hitpoints.

## What it does
- Random event while travelling (weight 100) and in the forest (weight 20).
- **Leave it alone**: nothing happens.
- **Pick it up**: the player drinks it. Success if `e_rand(0, X) <= 1`, where X = max(5, ceil(DKs/5)); that is 2 in 6 (about 33%) up to 25 DKs, falling to e.g. 2 in 21 at 100 DKs.
  - Success: +2 charm.
  - Failure: loses 50% of current hitpoints (rounded).

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `travel` (chance 100).
- Event hook `forest` (chance 20).

## Database & files
None.

## Notes
- The "below 0 becomes 1" guard can never trigger; a player with 1 HP loses round(0.5) = 1 and is left at 0 HP.
