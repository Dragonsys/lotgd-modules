# Old Bridge

`classic-lotgd/oldbridge.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** oldbridge_098.zip from dragonprime-reborn.ca

## Summary
A forest event with a rickety bridge over a ravine. Crossing can kill the player, injure them, or give experience; going around costs a turn.

## What it does
- Forest event, weight 100.
- **Go another way**: -1 forest fight.
- **Cross the bridge**, level 6 or higher, 1-6:
  1. Fall to death: dead, -5% experience, news entry.
  2. Badly injured: HP 1, -3% experience, and -1 attack if attack is 32 or more.
  3-6. Saved yourself: +5% experience, news entry ("nearly died").
- **Cross the bridge** below level 6: always saved but shaken, -2 forest fights (min 0).

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`, chance 100.

## Database & files
None.

## Notes
- "Go another way" can make forest fights negative (no floor).
- The attack loss in outcome 2 is permanent until the next dragon kill.
