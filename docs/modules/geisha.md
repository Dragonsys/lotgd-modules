# Geisha Girls

`classic-lotgd/geisha.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Harry B and Kenny Chu
**Requires:** None
**Source:** geisha.zip from dragonprime-reborn.ca

## Summary
One-screen forest event: the player chases off a bandit and receives a gold reward. No choices or risk.

## Resurrection compatibility
**Not planned for conversion.** A one-screen event with one small effect and no real choice.

## What it does
- Forest special event (chance 100).
- The player rescues a Geisha from a Forest Bandit (who escapes) and is given a random amount of gold between level x `mingold` and level x `maxgold`. Logged in the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold (multiplied by level), range 100–500 | 100 |
| maxgold | Maximum gold (multiplied by level), range 800–1000 | 100 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The `maxgold` default (100) is outside its own 800–1000 range, so until an admin saves the settings the reward is always exactly level x 100 gold.
- A free gold event with no downside; with saved settings it pays up to level x 1000 gold.
