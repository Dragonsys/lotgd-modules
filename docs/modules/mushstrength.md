# Mushroom Strength

`classic-lotgd/mushstrength.php` · **Category:** RPGSL · **Version:** 1.01 · **Author:** RPGSL
**Requires:** None
**Source:** mushstrength.zip from dragonprime-reborn.ca

## Summary
The original mushroom forest event: a coin flip between +1 attack with a full heal and -1 attack. Superseded by the Mushroom Forest Event (mushrooms) rewrite; do not run both.

## Resurrection compatibility
**Not planned for conversion.** A coin-flip forest event for plus or minus one attack, with little to it.

## What it does
Forest special event (chance 100). The player can take a bite or leave the mushrooms.
- Bite, 50%: full heal, +1 attack, -1 forest turn (if any left).
- Bite, 50%: -1 attack, -1 forest turn (if any left).
- Leave: nothing happens.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.
- `changesetting` – registered but not handled.

## Database & files
None.

## Notes
- Attack can be lowered below the player's base and even to zero or negative; there is no floor.
- The attack change lasts until the next dragon kill.
- After a bite, `specialinc` is not cleared; the core forest falls back to normal navigation because no navs are added.
