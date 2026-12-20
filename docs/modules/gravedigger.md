# Grave Digger

`classic-lotgd/gravedigger.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Robert
**Requires:** None
**Source:** gravedigger098.zip from dragonprime-reborn.ca

## Summary
A short forest event: the player meets the grave digger's corpse cart and may catch an illness that lowers attack and defense for 20 rounds.

## What it does
- Forest special event (weight 100).
- With `chance`% probability (default 60) the player catches "the English Sweats", "a cold" or "a virus" (flavour only) and gets the buff "Corpse Sickness": 20 rounds, attack and defense x0.9.
- Otherwise the player steps aside and nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Chance the player gets sick (30–90, steps of 5) | 60 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- `if ($randx==1 or 4)` is always true; the later checks for 2 and 3 override it, so the illness name still comes out right (1 and 4 give English Sweats).
