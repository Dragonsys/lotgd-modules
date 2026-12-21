# Brambles

`classic-lotgd/brambles.php` · **Category:** Forest Specials · **Version:** 0.5 · **Author:** LoneStrider of Legendgard
**Requires:** None
**Source:** brambles.zip from dragonprime-reborn.ca

## Summary
A short, purely negative forest event: the player stumbles into a bramble patch and loses half their hitpoints and a tenth of their forest fights.

## Resurrection compatibility
**Not planned for conversion.** A one-page forest event that only takes hitpoints and a forest fight.

## What it does
- Forest special event (weight 100). No choices.
- The player loses `round(hitpoints × 0.5)` hitpoints and `round(turns × 0.10)` forest fights.
- It cannot kill: at worst the player is left with half their current hitpoints.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Sets `specialinc` but adds no navs; the core event handler then clears it and shows the normal forest.
