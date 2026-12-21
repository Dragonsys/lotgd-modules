# Sudden Storm

`classic-lotgd/suddenstorm.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** suddenstorm098.zip from dragonprime-reborn.ca

## Summary
A one-page forest event where a storm costs the player forest turns.

## Resurrection compatibility
**Not planned for conversion.** A one-page forest event that only takes forest fights.

## What it does
- Forest special, chance 100, no choices.
- 3 in 5: the storm passes quickly, lose `minloss` turns. 2 in 5: a long storm, lose `maxloss` turns. Turns never go below 0.

## Settings
| Setting | Description | Default |
|---|---|---|
| minloss | Minimum turns to lose (1–10) | 1 |
| maxloss | Maximum turns to lose (2–20) | 3 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None.

## Notes
- The loss is exactly `minloss` or `maxloss`, never a value in between. The "lost 1 turns" text is not pluralised.
