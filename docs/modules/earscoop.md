# Ear Scoop

`classic-lotgd/earscoop.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Harry B and Kenny Chu
**Requires:** None
**Source:** earscoop.zip from dragonprime-reborn.ca

## Summary
A forest special based on a Chinese fairy tale: a poor old woman offers to sell her silver ear scoop for 10 gems. Paying is very generous (often 250 extra forest fights), so it is quite unbalancing as shipped.

## What it does
- Forest special event (weight 100). The old woman asks for 10 gems.
- **Give her 10 gems**:
  - With more than 10 gems (the check is `gems > 10`, so exactly 10 is not enough): pay 10 gems, then on a 1–5 roll: 1–3 (60%) +250 forest fights; 4–5 (40%) sell the scoop for 15 gems (net +5).
  - Not enough gems: she asks you to escort her home and you lose 1 forest fight.
- **Give her nothing**: -1 charm.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – the encounter (chance 100).

## Database & files
None.

## Notes
- +250 turns is a fixed, hard-coded reward with no setting; most servers will want to edit it down.
- The "not enough gems" branch can push turns below zero if the player had none left.
