# Hollow Tree Finds

`classic-lotgd/hollowtreefind.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Jeffrey Riddle, fixes by Tela
**Requires:** None
**Source:** hollowtreefind.zip from dragonprime-reborn.ca

## Summary
A short forest event: the player reaches into a hollow tree and finds gems or gold, or gets bitten by a snake and loses forest fights.

## What it does
Forest special event (weight 100), no choices:
- `gemsgain`% chance (default 25): gain `gemsget` gems (3).
- Otherwise, 50/50:
  - Snake bite: lose `turnlose` forest fights (2).
  - Gold: level x (`mingold`–`maxgold`) gold (10–50 per level).

## Settings
| Setting | Description | Default |
|---|---|---|
| gemsgain | Chance to gain gems (0–100) | 25 |
| gemsget | Gems received (1–25) | 3 |
| turnlose | Forest fights lost to the snake (1–5) | 2 |
| mingold | Minimum gold per level (0–50) | 10 |
| maxgold | Maximum gold per level (20–150) | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- When the player has fewer fights than `turnlose`, the code says "You have lost all of your remaining turns" but uses `==` instead of `=` and then subtracts anyway, so forest fights go negative.
