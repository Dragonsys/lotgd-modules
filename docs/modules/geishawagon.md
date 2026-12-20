# Geisha Wagon

`classic-lotgd/geishawagon.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Harry B and Kenny Chu
**Requires:** None
**Source:** geishawagon.zip from dragonprime-reborn.ca

## Summary
A forest event with mildly adult-themed text: a wagon of Geisha offers "service" for a gem. Every outcome is positive, including refusing or not having a gem.

## What it does
- Forest special event (chance 100).
- **Give a gem** (costs 1 gem), then one of four results, 25% each:
  - +10 forest turns and +10 hitpoints.
  - +5 gems ("scented undies" sold to a farmboy), net +4.
  - +5 max hitpoints and +5 hitpoints (permanent until DK).
  - Three specialty skill increments.
- **Give a gem** with no gems: the Geisha gives the player 2 gems.
- **Don't pay - leave**: +5 charm.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Very generous: no outcome has a cost beyond the single gem, and players without gems are given 2.
- The text is suggestive; consider whether it suits your server.
