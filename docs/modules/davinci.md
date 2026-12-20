# DaVinci the Painter

`classic-lotgd/davinci.php` · **Category:** Forest Specials · **Version:** 1.02 · **Author:** Enhas
**Requires:** None
**Source:** davinci.zip from dragonprime-reborn.ca

## Summary
A small forest event: a painter offers gold, based on the player's charm, in exchange for sitting for a portrait, which costs a few forest fights.

## What it does
- Forest event, chance 100.
- **Accept:** the player loses 1 to `maxfflost` forest fights (default up to 2, never below 0) and gains `level × random(charm + 40 … charm + 50)` gold, capped at `maxgold` (default 2000).
- **Refuse:** nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxgold | Maximum gold DaVinci can pay | 2000 |
| maxfflost | Maximum forest fights lost (1–3) | 2 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None.

## Notes
- No daily limit. Players with very negative charm (below −50) would get a negative payment, i.e. lose gold.
- With `turns` at 0 the player still gets paid while losing nothing.
