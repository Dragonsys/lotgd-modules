# Battered Shrine

`classic-lotgd/batteredshrine.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** batteredshrine_v1x.zip from dragonprime-reborn.ca

## Summary
A forest event where a knight at a dragon-ravaged shrine asks for a gem; in return a squire archer accompanies the player for a number of combat rounds.

## What it does
Forest event (weight 100).
- **Give a gem**: costs `gemcost` gems (default 1). The player gets one of three squires as a ×1.2 attack buff: Richard (16 rounds), Henry (14 rounds) or Patrick (12 rounds), each 1 in 3. If the player lacks the gems, nothing happens.
- **Don't give a gem**: nothing happens.
- The number of donations is counted in `totalgems`.

## Settings
| Setting | Description | Default |
|---|---|---|
| gemcost | Cost in gems to get a squire (1–25) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| totalgems | Total times player gave a gem | (none) |

## Hooks
- Event hook `forest` (100).

## Database & files
None.

## Notes
- Defines empty global functions `richard_run()`, `henry_run()` and `patrick_run()`, which could clash with other modules.
- `totalgems` counts donations, not gems, when `gemcost` is above 1.
