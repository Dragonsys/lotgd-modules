# Dragon PowerUp

`classic-lotgd/dragonup.php` · **Category:** Dragon · **Version:** 1.1 · **Author:** Kevin Hatfield, changes by Oliver Brendel
**Requires:** None
**Source:** dragonup.zip from dragonprime-reborn.ca

## Summary
Replaces the Green Dragon with one of five named variants that have altered stats. Only applies to players with more than one dragon kill.

## What it does
When the dragon fight is set up and the player has 2 or more dragon kills, one of five dragons is picked at random and its name and weapon replace the Green Dragon's. The player sees "It's not the Green Dragon... it is the X". Stat changes:
1. Health set to player's current hitpoints + 1–301.
2. Level 17, health + DK count + a roll from -145 to DK count (can lower health).
3. Level 17, attack reduced by DK/2 (not below 0).
4. Health + DK count.
5. Health + DK count.

The choice is written to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| dragonone | Dragon #1 name | Green Dragon of Kemsley |
| dragononew | Dragon #1 weapon | Ravaging Claws |
| dragontwo | Dragon #2 name | Green Dragon of the Keep |
| dragontwow | Dragon #2 weapon | Blinding Poison |
| dragonthree | Dragon #3 name | Green Dragon of the North |
| dragonthreew | Dragon #3 weapon | Freezing Winds |
| dragonfour | Dragon #4 name | Green Dragon of Kemsley |
| dragonfourw | Dragon #4 weapon (labelled "Name") | Fiery Breath of Despair |
| dragonfive | Dragon #5 name | Green Dragon of Lorz |
| dragonfivew | Dragon #5 weapon (labelled "Name") | Diseased Breath |

## Player preferences
None.

## Hooks
- `buffdragon` – picks and applies the variant.

## Database & files
None.

## Notes
- Variants 2 and 3 can make the dragon easier than normal; variant 1 bases health on the player's current (not max) hitpoints.
- Dragons 1 and 4 have the same default name.
