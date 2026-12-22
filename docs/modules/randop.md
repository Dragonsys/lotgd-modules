# Random Doppleganger

`classic-lotgd/randop.php` · **Category:** Forest Specials · **Version:** 0.1 · **Author:** Chris Vorndran
**Requires:** None
**Source:** randop.zip from dragonprime-reborn.ca

## Summary
A harmless forest joke event: the player meets a "doppelganger" of a random other player and ends up with that player's weapon *name*. Stats do not change.

## Resurrection compatibility
**Not planned for conversion.** It is a forest joke that only gives the player another player's weapon name.

## What it does
- Forest event, weight 100. Choices:
  - **Be a Hero:** a random other account is picked; the player's weapon name is replaced with that account's weapon name (damage and value unchanged), and a news item is posted. The other player is not affected.
  - **Wuss Out:** +1 experience.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` — chance 100.

## Database & files
Reads `accounts` (name, sex, weapon).

## Notes
- The weapon name is purely cosmetic but persists until the player buys a new weapon; it may mislead about the weapon's actual damage.
- The random pick includes any account (inactive, banned, NPC).
- See `randomencounter` for a modified version that swaps real weapon stats.
