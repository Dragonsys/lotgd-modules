# Talk Ramius

`classic-lotgd/talktoram.php` · **Category:** Graveyard Specials · **Version:** 1.0 · **Author:** Harry Balzitch
**Requires:** None
**Source:** talktoram0.zip from dragonprime-reborn.ca

## Summary
A graveyard event where the dead player chats with Ramius and gains grave fights and favor.

## Resurrection compatibility
**Not planned for conversion.** A graveyard event that only gives grave fights and favor.

## What it does
- Graveyard event, chance 100 (the graveyard only runs events if the game's graveyard special chance is above 0), no choices.
- Gives +5 grave fights and 20–75 favor.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `graveyard` – chance 100.

## Database & files
None.

## Notes
- No daily limit and no cost: each time it fires the player gains favor, which makes resurrection (100 favor by default) much cheaper. Amounts are hardcoded.
