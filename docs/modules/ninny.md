# Prancing Ninny

`classic-lotgd/ninny.php` · **Category:** Forest Specials · **Version:** 0.8 · **Author:** Steve McCorry
**Requires:** None (uses `alignment` if active)
**Source:** ninny.zip from dragonprime-reborn.ca

## Summary
A forest event where the player meets a silly prancing man and can trip him (random reward or harm, one outcome is death) or let him be.

## What it does
- Forest event, weight 100.
- **Let him be**: alignment +3 (if `alignment` is active); nothing else.
- **Trip him**: alignment -3, then 1-7:
  1. He falls on you and you suffocate: dead (no gold or experience lost), news entry.
  2. Nearly suffocate: -1 turn, HP cut to 10% (min 1).
  3. Full heal and +1 turn.
  4. +1 gem.
  5. +1-4 gems.
  6. "Pranciful Unicorn" buff (attack x1.2, 20 rounds; +10 rounds if already active).
  7. Full heal and +1 turn.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`, chance 100.

## Database & files
None.

## Notes
- The `op` values contain spaces and `!` ("Trip him!", "Let him be") and are put in the link unencoded.
- The death outcome (1 in 7 for tripping) has no penalty beyond losing the rest of the day.
