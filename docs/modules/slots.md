# Multi Slots

`classic-lotgd/slots.php` · **Category:** RPGSL · **Version:** 1.25 · **Author:** RPGSL & Lonny Luberts & Sixfoot
**Requires:** pqcasino 1.02 (Lonny Luberts)
**Source:** slots.zip from dragonprime-reborn.ca

## Summary
Seven gold slot machines (Dragon, Gem, Death, Fruit, Color, LOTGD, Number) for the PQ Casino, each with its own cost, progressive jackpot and mini-jackpot. The readme claims a 102.8% payout; several bugs make the odds setting and jackpot reset not work.

## What it does
- In the PQ Casino each active machine is listed with its cost and current jackpot.
- Each pull costs the machine's `...cost` gold and spins three reels of seven symbols (images from `images/slots/`). Payouts:
  - three of symbol 7: the jackpot; two of symbol 7: the mini-jackpot (and the jackpot grows by 5 x cost); both add news
  - symbol 6: three = 1000 x cost, two = 10 x cost, one = 1.5 x cost
  - three of symbol 5/4/3/2 = 200/100/50/25 x cost
  - three of symbol 1 = cost/2 back, and jackpot +cost/2, mini-jackpot +cost/3
- The page shows the pay table and a **Pull Lever** nav.
- **Install:** copy the `modules/slots/` image folder (the `.jpg` files) into the game's `images/` folder as `images/slots/` (readme step 1). The readme is at `modules/slots/readme.txt`.

## Settings
| Setting | Description | Default |
|---|---|---|
| newdayodds | Randomise odds at new day (overrides manual settings) | 0 |
| oddstimes | How many machines to randomise (1-5) | none |
| dragonslot / gemslot / deathslot / fruitslot / colorslot / lotgdslot / numberslot | Machine active | 1 |
| dragoncost, gemslotcost, deathslotcost, fruitslotcost, colorslotcost, lotgdslotcost, numberslotcost | Cost per pull | 5, 10, 15, 5, 20, 25, 5 |
| ...jackpot | Current jackpot per machine | 5000, 10000, 15000, 5000, 20000, 25000, 5000 |
| ...basejackpot | Jackpot reset value | same as above |
| ...minijackpot | Current mini-jackpot | 250, 500, 750, 250, 1000, 1250, 250 |
| ...baseminijackpot | Mini-jackpot reset value | same as above |
| ...odds | Chance of winning (Best, Better, Normal, Poor, Worst) | Normal |

(The Dragon machine's keys use the prefix `dragon`; the others use `gemslot`, `deathslot`, etc.)

## Player preferences
None.

## Hooks
- `pqcasino`: machine list and links (only hooked if pqcasino was active at install).
- `newday-runonce`: odds randomisation.

## Database & files
Module settings only. 49 reel images bundled in `modules/slots/` (plus three stray "Copy of numberslot*.jpg").

## Notes
- **Bug:** the odds are read from `$curslotodd` but the key is stored in `$currslotodd`, so the odds setting is never used and every machine always runs at the "Best" (0) offset.
- **Bug:** winning the main jackpot calls `set_module_setting("jackpot", ...)` (wrong key) and the end of the page then saves the unreduced jackpot back, so the jackpot never resets to its base value after being won.
- **Bug:** with `newdayodds` on, new day sets every machine's *active* flag to 2 (disabling all of them, since the menu checks `== 1`) and then writes random 0-4 values into active flags rather than odds settings, so machines randomly vanish. The loop also runs `oddstimes - 1` times.
- Any `op` other than `begin` charges a pull, which is normal here since only Pull Lever links are offered.
