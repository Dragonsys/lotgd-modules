# Lose Gold

`classic-lotgd/losegold.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Kevin Hatfield - Arune
**Requires:** None
**Source:** losegold98.zip from dragonprime-reborn.ca

## Summary
A forest special where the player drops all the gold they are carrying. No settings, no choices.

## Resurrection compatibility
**Not planned for conversion.** A forest event that only takes the gold the player carries.

## What it does
- Forest event (chance 100). Sets the player's gold on hand to 0 and logs it. Bank gold is not touched.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – the event, chance 100.

## Database & files
None.

## Notes
- Always takes all carried gold; there is no setting to soften it.
