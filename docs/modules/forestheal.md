# Random Forest Healer

`classic-lotgd/forestheal.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Joshua Ecklund
**Requires:** None
**Source:** forestheal.zip from dragonprime-reborn.ca

## Summary
A one-screen forest event: a wandering healer either heals the player a random amount or, as an "evil healer", takes hitpoints away.

## Resurrection compatibility
**Not planned for conversion.** A one-screen forest event that only heals or hurts the player a little.

## What it does
- Random forest event (weight 100).
- `percenthurt`% chance (default 10), if the player has more than 1 HP: an evil healer removes a random 1 to (HP - 1) hitpoints (never kills).
- Otherwise a normal healer heals a random 0 to (missing HP) points. If the player is already at full health, they lose one forest fight instead.

## Settings
| Setting | Description | Default |
|---|---|---|
| percenthurt | Chance to get hurt (0–100) | 10 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The forest fight is removed without checking for 0, so turns can go negative.
