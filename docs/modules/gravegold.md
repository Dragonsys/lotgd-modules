# Grave Gold

`classic-lotgd/gravegold.php` · **Category:** Graveyard Specials · **Version:** 1.0 · **Author:** Harry Balzitch
**Requires:** None
**Source:** gravegold.zip from dragonprime-reborn.ca

## Summary
A graveyard special event where the dead player finds pouches of gold. The reward is a multiple of the gold the player is carrying, so it is usually nothing.

## Resurrection compatibility
**Not planned for conversion.** A graveyard event that only gives some gold.

## What it does
- Graveyard special event (weight 100).
- Computes 2.5 x the player's gold on hand and adds that amount both to gold on hand and to the bank. The text always says the player found "many pouches" of gold.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `graveyard` (chance 100).

## Database & files
None.

## Notes
- Players normally lose their gold on hand when they die, so the reward is usually 0. If a player is dead with gold on hand (other modules or admin edits), the total grows to 6x (3.5x on hand plus 2.5x in the bank) each time the event fires.
- The amount is a float (e.g. x2.5) added to integer fields.
