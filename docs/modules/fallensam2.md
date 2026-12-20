# Fallen Samurai II

`classic-lotgd/fallensam2.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Harry B and Kenny Chu
**Requires:** None
**Source:** fallensam2.zip from dragonprime-reborn.ca

## Summary
Variant of Fallen Samurai where the player also reads the samurai's journal. Very generous: every occurrence gives permanent attack and defence and 1000 experience.

## What it does
- Forest special event (weight 100), no choices: gain level × `mingold` to level × `maxgold` gold, +2 attack, +2 defence and +1000 experience.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to find (multiplied by level), range 200–300 | 10 |
| maxgold | Maximum gold to find (multiplied by level), range 800–1500 | 100 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the find (chance 100).

## Database & files
None.

## Notes
- No limit on how often it can fire; +2/+2 and 1000 experience each time can unbalance a server (stats reset at the next dragon kill).
- As with `fallensam`, the defaults are below the declared slider ranges and change sharply once the settings are saved.
