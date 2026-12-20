# Stones

`classic-lotgd/stonesgame.php` · **Category:** PQcomp · **Version:** 2.0 · **Author:** Lonny Luberts
**Requires:** pqcasino (not declared in `requires`, but the hook is only installed if pqcasino is active)
**Source:** stonesgame98.zip from dragonprime-reborn.ca

## Summary
A gem gambling game for Lonny's PQ Casino: an old woman draws three stones and pays out in gems depending on the combination.

## What it does
- Adds a "Stones" link to the PQ Casino.
- Each play costs 1 gem. Three stones are drawn, each showing stone 1, stone 2 or a blank (image 3). Payouts (gems handed back, stake included):
  - two stone 1 plus a blank or a stone 2: 1 gem (stake back);
  - two stone 2 plus anything else: 2 gems;
  - three stone 1: 4 gems;
  - three stone 2: 8 gems;
  - anything else: the gem is lost.
- The draw is weighted (roughly one third each for the first stone; later stones are more often blank). "Bet again" repeats without limit; "Play Something Else" returns to the casino.
- Install: copy `modules/stonesgame/images/stone1.gif`, `stone2.gif`, `stone3.gif` to the game's `images/` folder; the page references `images/stoneN.gif`.

## Settings
None.

## Player preferences
None.

## Hooks
- `pqcasino` – adds the Stones nav (installed only when pqcasino is active at install time).

## Database & files
No tables. Game logic is in `modules/lib/stonesgame.php`. Images in `modules/stonesgame/images/`.

## Notes
- If pqcasino is not active when this module is installed, no hook is registered; reinstall after enabling the casino.
- No daily limit on plays.
- Prints a credit link to pqcomp.com on every page.
