# Find Gems II

`classic-lotgd/findgem2.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert, updated version of Eric Stevens' Findgem
**Requires:** None
**Source:** findgem2.zip from dragonprime-reborn.ca

## Summary
Replacement for the core Find Gem forest event: the player finds one gem, with one of ten random flavour texts instead of one.

## What it does
- Random event in the forest (weight 100) and while travelling (weight 20).
- Picks one of ten messages (pouch under a shrub, sparkling stone, wizard's stick, a corpse, etc.) and gives +1 gem. Logged in the debug log.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).
- Event hook `travel` (chance 20).

## Database & files
None.

## Notes
- Meant to be used instead of the core `findgem` module; running both doubles gem finds.
