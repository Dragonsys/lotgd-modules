# Wishingwell

`classic-lotgd/wishingwell.php` · **Category:** Forest Specials · **Version:** 1.4 · **Author:** DaFish, updated by Robert
**Requires:** None
**Source:** wishingwell.zip from dragonprime-reborn.ca

## Summary
A simple forest special: the player finds a wishing well with a slide and wishes for power, speed, experience or wealth, with a mix of small rewards and penalties.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [The Wishing Fountain](fountain.md) (`fountain`), replaces it, together with [Well of Enutorf](wellenutorf.md): a new module for Resurrection Enhanced with the same idea, in [enhanced/fountain/](../../enhanced/fountain/README.md).

## What it does
Forest event (chance 100). Choices and outcomes:
- **Power** (1–5): 1–3 "Well Power" buff, attack x1.2 for 15–25 rounds; 4–5 lose 70% of current hitpoints (only if that leaves at least 1).
- **Speed** (1–7): 1 +2 turns; 2 +1 turn; 3–5 nothing; 6–7 lose 1 turn (if any).
- **Experience** (1–10): 1–3 +2% experience (min 10); 4 +5% experience (min 10) and lose 70% hitpoints; 5 nothing; 6–10 lose 70% hitpoints.
- **Wealth** (1–6): 1–3 level x 50 gold plus 1–3 gems (logged to debuglog); 4–6 nothing.
- **Leave**: walk away.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`: chance 100.

## Database & files
None.

## Notes
- Wealth gives a 50% chance of 1–3 gems at no cost and with no daily limit, which is generous compared with most forest events.
