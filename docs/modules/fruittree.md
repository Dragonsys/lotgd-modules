# Fruit Tree

`classic-lotgd/fruittree.php` · **Category:** Forest Specials · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** fruittree.zip from dragonprime-reborn.ca

## Summary
A one-screen forest event: the player eats fruit from a tree and either picks up two mildly annoying fly buffs or regains some hitpoints.

## What it does
- Forest special event (chance 100). The tree is a Peach, Pear or Apple tree.
- 60% chance: the player is followed by flies and gets two buffs:
  - **Fruit Fly**: 40 rounds, defence x0.9.
  - **Annoying Fly**: 50 rounds, attack x0.9.
- 40% chance: "You feel really refreshed". If below max hitpoints the player gains 10% of their *current* hitpoints.
- No choices; the event ends after the text.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The fruit pick uses `if ($randx==1 or 4)`, which is always true; it only works because the Pear and Apple checks come afterwards. Peach is 50% likely.
- The hitpoint gain is a fraction (not rounded) and is not capped at max hitpoints.
- `fruittree_dohook()` prints an "Un-Installing" message but no hooks are registered, so it is never called.
