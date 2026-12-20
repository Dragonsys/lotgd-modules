# Showing Off

`classic-lotgd/showoff.php` · **Category:** Forest Specials · **Version:** 0.1 · **Author:** Steve McCorry
**Requires:** None
**Source:** showoff.zip from dragonprime-reborn.ca

## Summary
A small forest event where the player meets a crowd and may show off: usually they gain charm and gold, sometimes they get pelted with tomatoes and lose charm.

## What it does
- Forest event (chance 100). Choices: **Show off!** or **Pass on by** (nothing happens).
- Showing off: 2 in 3 chance of +`charm` charm and `gold` x level gold; 1 in 3 chance of -`charm` charm.
- No turn cost and no daily limit.

## Settings
| Setting | Description | Default |
|---|---|---|
| charm | Charm gained or lost for showing off | 5 |
| gold | Gold gained, multiplied by level | 100 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Expected value is positive (net +1.67 charm and ~67 x level gold per showing off) with no cost, so the event is a free bonus each time it fires.
- Charm can go negative on the tomato result.
