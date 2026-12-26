# Wannabe Knight II

`classic-lotgd/wannabe2.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** wannabe2_098.zip from dragonprime-reborn.ca

## Summary
A forest event where the player fends off a Wannabe Knight (gaining 2% experience) and can chase him for a random result, from more experience or gold to death.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [The Would-Be Knight](wouldbeknight.md) (`wouldbeknight`), replaces it, together with [Wannabe Knight 1](wannabe1.md): a new quest for Resurrection Enhanced on Quest Hall, in [enhanced/wouldbeknight/](../../enhanced/wouldbeknight/README.md).

## What it does
- Forest event, chance 100. The player gains 2% experience immediately.
- **Return to forest**: nothing more.
- **Chase after him** costs 1 forest turn, then (1 in 5 each):
  1. Badly injured: lose 2 more turns (if the player has at least 2).
  2. Fight him off: +2% experience.
  3. Knocked down: HP set to 2, lose 3% experience.
  4. Killed: dead, lose 5% experience and all gold on hand, news line.
  5. He apologises and pays level x 30-50 gold for silence.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The chase subtracts the turn with `$session[user][turns]--` (unquoted keys). PHP 7 accepts this with warnings; PHP 8 throws an error, so the chase breaks there.
- In outcome 5 the amount is printed before `$gold` is set, so the text shows a blank amount (the gold is still given).
- The chase can take turns below 0.
