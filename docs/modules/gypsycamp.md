# Gypsy Camp

`classic-lotgd/gypsycamp.php` · **Category:** Forest Specials · **Version:** 1.4 · **Author:** Robert
**Requires:** None
**Source:** gypsycamp.zip from dragonprime-reborn.ca

## Summary
A forest event where the player wanders into a gypsy camp and picks one of eight activities, each a 50/50 gamble on hitpoints, forest fights, charm, gold or a buff.

## What it does
Forest special event (weight 100). The player picks one option, each with a 50% good / 50% bad outcome (`hp` = `hpoints` setting, `ch` = `cpoints`):

| Option | Good | Bad |
|---|---|---|
| Bread | +hp HP | -1 forest fight |
| Bucket of Water | HP fully restored | -hp HP (min 1) |
| Goblet of Wine | +hp HP | -hp HP (min 1) |
| Spanish Fly | +5 HP, buff "Spanish Fly" 20 rounds attack/defense x1.2 | -5 HP (min 1), buff "Spanish Flu" 20 rounds attack/defense x0.8 |
| Blind Gypsy | HP fully restored, +3 forest fights | -hp HP, -3 forest fights (min 0) |
| Gypsy Dancer | +ch charm | -ch charm |
| Myra the Gypsy (bath) | +hp HP | -hp HP |
| Vlad the Gypsy | +20 gold for your scarf | -hp HP (min 1) |
| Return to Forest | — | always -1 forest fight |

## Settings
| Setting | Description | Default |
|---|---|---|
| hpoints | Hitpoint loss/gain (1–25) | 2 |
| cpoints | Charm loss/gain (1–25) | 2 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The Blind Gypsy and Myra HP losses have no minimum, so HP can drop to 0 or below without death; Bread and "Return to Forest" can make forest fights negative.
- Leaving costs a forest fight, so the player is effectively forced to gamble.
