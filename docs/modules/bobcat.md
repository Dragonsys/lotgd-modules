# bobcat

`classic-lotgd/bobcat.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Gator, based on tutorial by Shannon Brown
**Requires:** None
**Source:** bobcat.zip from dragonprime-reborn.ca

## Summary
A one-line event: a bobcat stalks the player, who drops a gem while running away.

## Resurrection compatibility
**Not planned for conversion.** A one-screen event with one small effect and no real choice.

## What it does
- Forest event (weight 100) and travel event (weight 20).
- The player loses 1 gem. Logged with `debuglog`.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.
- Event hook `travel` – chance 20.

## Database & files
None.

## Notes
- There is no check for having a gem, so players with 0 gems go to −1.
