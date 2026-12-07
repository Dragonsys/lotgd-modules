# Find Gold

`modules/findgold.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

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
