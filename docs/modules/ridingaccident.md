# Riding Accident 1.1

`classic-lotgd/ridingaccident.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Fliquid
**Requires:** None
**Source:** ridingaccident.zip from dragonprime-reborn.ca

## Summary
A harsh forest/travel event: a player with a mount loses it permanently; a player without one finds a gem.

## What it does
- Forest event (weight 25) and travel event (weight 10).
- With a mount: it trips and breaks a leg, the player puts it down. `hashorse` is set to 0, the mount buff is removed, a news line is added. No refund.
- Without a mount: the player moves a branch and finds 1 gem.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`: weight 25.
- Event hook `travel`: weight 10.

## Database & files
None.

## Notes
- Losing a bought mount with no warning or choice is severe; consider lowering the weights.
