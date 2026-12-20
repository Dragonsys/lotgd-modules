# Super Dragon Slots

`classic-lotgd/superslots.php` · **Category:** RPGSL · **Version:** 1.06 · **Author:** RPGSL
**Requires:** pqcasino 1.02 (Lonny Luberts)
**Source:** superslots.zip from dragonprime-reborn.ca

## Summary
A 3x3 slot machine for the PQ Casino with eight paylines, a progressive jackpot, a progressive mini-jackpot and gem prizes. Jackpots are shared across all players.

## What it does
- The casino shows "Super Dragon Slots (cost gold)" and the current jackpot. Each pull costs `cost` (16) gold.
- Nine weighted tiles are rolled. Prizes (paid per line across 3 rows, 3 columns and 2 diagonals):
  - Dragons anywhere on the grid: 9 = progressive jackpot (resets to `basejackpot`); 8/7/6/5 = 87.5/75/50/25% of the jackpot (taken out of it); 4 = 50x cost; 3 = 18.75x; 2 = 3x.
  - Three dragons in a line: `dragongems` gems.
  - Three 3-chests 312.5x; three 2-chests 156.25x; three 1-chests the mini-jackpot (resets to `baseminijackpot`, news line).
  - Other three-of-a-kind and shield combinations from 0.25x to 125x cost; three blanks 0.2x (also adds to the jackpot).
  - A single chest in the centre with no other of its kind raises the mini-jackpot.
- The page shows the player's running gold won, gems won and spin count, a pay table and a win chart image, with links to reset these stats.
- Install: copy the images from `modules/superslots/` to `images/superslots/` (the page loads `images/superslots/*.jpg` and `superslots_graph.gif`).

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost to play | 16 |
| jackpot | Current jackpot | 100000 |
| basejackpot | Jackpot reset to after win | 100000 |
| minijackpot | Current mini-jackpot | 5000 |
| baseminijackpot | Mini-jackpot reset to after win | 5000 |
| dragongems | Gems won for three dragons in a row | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gemswon | Number of gems won | 0 |
| goldwon | Total gold won or lost | 0 |
| spins | Total number of spins | 0 |

## Hooks
- `pqcasino` – casino nav and jackpot line.

## Database & files
No tables; jackpots are module settings rewritten on every page view. Images in `modules/superslots/`.

## Notes
- The left-column chest lines test `$s4` (the raw 1–10000 roll) instead of `$sx4`, so they almost never pay; some column wins are labelled "2-Chests" when they pay the 3-chest amount.
- Jackpot values are read at page start and written at page end, so two players spinning at the same time can overwrite each other's jackpot changes.
- News lines name a hardcoded "Kemsley Casino".
- If pqcasino is inactive at install the message says "NOT Hooking" but the hook is installed anyway.
