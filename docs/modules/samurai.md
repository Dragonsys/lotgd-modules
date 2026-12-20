# Samurai

`classic-lotgd/samurai.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Harry B and Kenny Chu
**Requires:** None
**Source:** samurai.zip from dragonprime-reborn.ca

## Summary
A very generous forest event: below level 15 the player gains a full level for their remaining turns; at level 15 they get a large gold payment.

## What it does
Forest event, weight 100.
- Below level 15: all remaining turns are set to 0, and the player gains +1 level, +1 attack, +1 defense, +10 max hitpoints and +500 experience.
- At level 15 or higher: 500–5000 gold.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`: weight 100.

## Database & files
None.

## Notes
- The level-up skips the master fight and ignores experience requirements, and can repeat every time the event fires. Combined with weight 100 this is a major balance problem; consider a much lower weight.
