# the Flower

`classic-lotgd/theflower.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** theflower.zip from dragonprime-reborn.ca

## Summary
A tiny forest event: the player finds wild flowers and either gains or loses 1 charm.

## Resurrection compatibility
**Not planned for conversion.** A tiny forest event that only gives or takes 1 charm.

## What it does
- Forest special event (weight 100).
- A 1–100 roll against `percentage` (default 50): at or below it the player steps in dragon dung and loses 1 charm (only if charm is at least 1); otherwise they pin a flower on their armor and gain 1 charm.
- No choices, no daily limit.

## Settings
| Setting | Description | Default |
|---|---|---|
| percentage | Chance player gains or loses 1 charm (actually the chance to lose) | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the flower event, chance 100.

## Database & files
None.

## Notes
- The setting label says "gains or loses"; the value is the chance of losing charm.
