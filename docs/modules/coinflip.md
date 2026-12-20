# Coin Flip

`classic-lotgd/coinflip.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Jeffrey Riddle
**Requires:** None
**Source:** coinflip.zip from dragonprime-reborn.ca

## Summary
A forest event where a dwarf offers a coin-flip bet for a fixed amount of gold. Very small module with two significant bugs.

## What it does
- Forest event (weight 100). The dwarf offers a bet of `goldbetamount` gold (default 5000).
- **Yes**: with `coinflipchance`% (default 50) the player wins that much gold; otherwise they lose it.
- **No**: the dwarf calls the player scared; nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| coinflipchance | Chance the player will be right (%) | 50 |
| goldbetamount | Wager (250–10000) | 5000 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- There is no check that the player has the wager; losing takes it anyway, so gold goes negative.
- `specialinc` is never cleared and no navs are added after the outcome, so the player stays inside the event; returning to the forest shows the dwarf again and the bet can be repeated indefinitely.
- The bet amount is not scaled to level; at the default 5000 it is large for low-level players.
