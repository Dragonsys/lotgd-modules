# Find Gold

`modules/findgold.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

## Summary
Simple special event: the player finds some gold, scaled by level.

## What it does
- Forest event (chance 100) and travel event (chance 20). The player finds a random amount between `mingold` x level and `maxgold` x level gold. No choices.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to find, multiplied by level (0-50) | 10 |
| maxgold | Maximum gold to find, multiplied by level (20-150) | 50 |

## Player preferences
None.

## Hooks
- `forest` (event hook) — chance 100.
- `travel` (event hook) — chance 20.

## Database & files
None.
