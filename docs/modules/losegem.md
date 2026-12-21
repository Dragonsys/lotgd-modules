# Lose Gems

`classic-lotgd/losegem.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Kevin Hatfield - Arune, modified by DaveS
**Requires:** None
**Source:** losegem980.zip from dragonprime-reborn.ca

## Summary
A forest special where the player falls off a cliff and loses some gems. Pure loss, no choices.

## Resurrection compatibility
**Not planned for conversion.** A forest event that only takes some gems.

## What it does
- Forest event (chance 100). The player loses either `percentage`% of their gems (default 5, rounded) or a fixed `number` of gems (default 2, capped at what they carry), depending on `losegem`.
- The text says whether they lost nothing, one gem, several, or all of them. The loss is written to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| losegem | Lose a percentage or a number of gems | Percentage |
| percentage | Percentage of gems to lose (0–100) | 5 |
| number | Number of gems to lose | 2 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the event, chance 100.

## Database & files
None.

## Notes
- Missing space in the output ("Luckily youlived").
