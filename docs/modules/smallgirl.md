# Small Girl

`classic-lotgd/smallgirl.php` · **Category:** Forest Specials · **Version:** 1.4 · **Author:** Robert
**Requires:** None
**Source:** smallgirl.zip from dragonprime-reborn.ca

## Summary
A small forest event: a lost girl asks to be walked back to the village. Helping costs a turn and usually earns a gem; refusing costs a little charm and HP.

## What it does
- Forest event (chance 100). Choices:
  - **Walk her** (costs 1 turn): players with fewer than 3 gems always get a gem. Players with 3 or more get a gem 1 in 10, +1 charm and +1 HP 1 in 10, otherwise nothing.
  - **Leave her there**: hit by a rock: -1 charm and HP reduced to 95%.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Walking her does not check that the player has a turn left, so turns can go to -1.
- Charm can go negative on refusal.
