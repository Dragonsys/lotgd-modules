# Guido the Goblin

`classic-lotgd/guido.php` · **Category:** General · **Version:** 1.02 · **Author:** Chris Vorndran
**Requires:** None
**Source:** guido.zip from dragonprime-reborn.ca

## Summary
Stops players with a negative bank balance (bank debt) from fighting the Green Dragon until they pay the debt from gold on hand.

## What it does
- When a player opens the dragon's lair (`dragon.php` with no op) while `goldinbank` is below 0, they are redirected to Guido the goblin debt collector.
- If gold on hand is greater than the debt, "Pay off Debts" takes the debt from their gold, sets the bank balance to 0 and offers "Fight the Dragon!".
- Otherwise Guido bars them from the dragon; only the village link is offered.

## Settings
None.

## Player preferences
None.

## Hooks
- `header-dragon`: redirects indebted players.
- Provides hook `guido_block`: other modules can set `break` to skip the check.

## Database & files
None.

## Notes
- The pay-off check uses `>`, so a player with gold exactly equal to the debt cannot pay.
- The pay-off page doesn't check gold again and trusts the navigation that leads to it.
