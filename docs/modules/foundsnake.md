# Found Snake

`classic-lotgd/foundsnake.php` · **Category:** Forest Specials · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** foundsnake098.zip from dragonprime-reborn.ca

## Summary
A one-screen forest event: the player startles a snake and is bitten, losing a percentage of current hitpoints.

## Resurrection compatibility
**Not planned for conversion.** A one-screen forest event that only takes a percentage of hitpoints.

## What it does
- Random forest event (weight 100).
- One of six snakes (1–11 roll); the player keeps 95%, 90%, 85%, 80% or 75% of current HP (each 2 in 11), or 65% for the large snake (1 in 11).
- Never fatal; no choices.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Hitpoints are multiplied without rounding, so they become fractional values.
