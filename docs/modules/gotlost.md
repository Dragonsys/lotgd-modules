# Getting Lost

`classic-lotgd/gotlost.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Kevin Hatfield - Arune
**Requires:** None
**Source:** gotlost98.zip from dragonprime-reborn.ca

## Summary
One-line forest event: the player gets lost and loses one forest turn.

## Resurrection compatibility
**Not planned for conversion.** A one-line forest event that only takes a forest fight.

## What it does
- Forest special event (chance 100). No choices.
- The player loses 1 forest turn (logged in the debug log).

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Turns are not checked first, so a player with 0 turns left can go to -1.
