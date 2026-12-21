# Gopher Hole

`classic-lotgd/gopherhole.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Harry Balzitch
**Requires:** None
**Source:** gopherhole.zip from dragonprime-reborn.ca

## Summary
One-screen forest event: the player steps into a gopher hole and traps a leprechaun, who pays gold for his freedom.

## Resurrection compatibility
**Not planned for conversion.** A one-screen forest event that only pays some gold.

## What it does
- Forest special event (chance 100). No choices.
- The player gains a random amount between level x `mingold` and level x `maxgold` gold. Logged in the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold, multiplied by level (range 100–300) | 100 |
| maxgold | Maximum gold, multiplied by level (range 500–1000) | 100 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- `maxgold`'s default (100) is below its range; until settings are saved the reward is always exactly level x 100 gold. After saving it can be up to level x 1000, which is generous for a no-risk event.
