# Wannabe Knight 1

`classic-lotgd/wannabe1.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** wannabe1_098.zip from dragonprime-reborn.ca

## Summary
A one-screen forest event: a "Wannabe Knight" attacks, the player's armour protects them, he runs away, and the player gains 2% of their current experience.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [The Would-Be Knight](wouldbeknight.md) (`wouldbeknight`), replaces it, together with [Wannabe Knight II](wannabe2.md): a new quest for Resurrection Enhanced on Quest Hall, in [enhanced/wouldbeknight/](../../enhanced/wouldbeknight/README.md).

## What it does
- Forest event, chance 100.
- The player gains round(experience x 0.02). No choices.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Sets `alive` to true for no reason (harmless in the forest).
- A formatting typo (`` ` ^ ``) leaves a stray code in the experience line.
- See wannabe2 for the follow-up event.
