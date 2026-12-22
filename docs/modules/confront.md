# Confront

`classic-lotgd/confront.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (gemdust_wayback)

## Summary
A short joke encounter with MightyE (the LotGD author) who either ties the player to a tree, costing turns, or wanders off, sometimes handing over a turn.

## Resurrection compatibility
**Not planned for conversion.** It is a single screen with one small effect and no real choice for the player.

## What it does
- Random event in the forest and on travel between cities (weight 100 each).
- If the player has more than 1 turn: 50% chance MightyE ties them to a tree and they lose 2 turns.
- Otherwise he says hello and leaves; 1 in 4 of those times he gives +1 turn.
- No choices.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.
- Event hook `travel` – chance 100.

## Database & files
None.

## Notes
- The `travel` event hook only fires if the cities module's travel events are in use.
