# Find Gold II

`classic-lotgd/findgold2.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert, updated version of Eric Stevens' Findgold
**Requires:** None
**Source:** findgold20.zip from dragonprime-reborn.ca

## Summary
Replacement for the core Find Gold forest event: the player finds level-scaled gold, with one of ten random flavour texts.

## What it does
- Random event in the forest (weight 100) and while travelling (weight 20).
- Gold found is random between level x `mingold` and level x `maxgold` (defaults 10 and 50 per level).
- One of ten messages (a corpse, an old chest, rewarded by travellers or a merchant, etc.). Logged in the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to find (multiplied by level), 0–50 | 10 |
| maxgold | Maximum gold to find (multiplied by level), 20–150 | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).
- Event hook `travel` (chance 20).

## Database & files
None.

## Notes
- Meant to be used instead of the core `findgold` module.
