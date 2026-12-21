# Butter Cup

`classic-lotgd/buttercup.php` · **Category:** Forest Specials · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** buttercup.zip from dragonprime-reborn.ca

## Summary
A tiny forest event: the player naps among flowers and either heals 5 hitpoints or loses a forest fight.

## Resurrection compatibility
**Not planned for conversion.** A tiny forest event that only heals 5 hitpoints or takes a forest fight.

## What it does
- Forest special event (weight 25), no choices.
- If the player is below maximum hitpoints they gain 5 hitpoints; otherwise they lose 1 forest fight.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 25).

## Database & files
None.

## Notes
- The +5 heal is not capped, so a player 1–4 HP below maximum ends up slightly above it.
- The turn loss can take turns below 0 if the player has none left.
