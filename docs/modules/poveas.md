# Poveas's Pheasant Hunt

`classic-lotgd/poveas.php` · **Category:** Forest · **Version:** 3.0 · **Author:** Reznarth, updates by Lonny Luberts
**Requires:** None
**Source:** poveas.zip from dragonprime-reborn.ca

## Summary
A forest side activity: buy a hunting dog, a bow and arrows, then spend a few daily hunting turns for small random rewards (gold, experience, favor, stats, gems) or minor penalties.

## What it does
- Forest nav "Poveas's Pheasant Hunt". Equipment must be bought in order: dog (`dogcost`, default 250 gold), then bow (`bowcost`, 50), then arrows (`arrowcost`, 5 each, quantity typed into a form).
- With dog, bow and at least one arrow the player can hunt up to `huntingturns` (default 5) times per new day. Each hunt uses one arrow and one turn and rolls 1–200:
  - 1–25: +10 gold; 26–50: the dog wants a bone and will not hunt until one is bought (`bonecost`, 2 gold); 51–99, 181–185: nothing.
  - 101–109: −1 charm; 111–129: −1 forest fight; 140: −(level×5) experience; 160: −1 max HP; 191–199: −10 HP (not below 1); 186–189: the dog runs away (must buy a new one).
  - 100: +level×5 gold; 110: +level×5 experience; 130: +level×2 favor; 131–139: +2 gold; 141–149: +1 forest fight; 150: +1 max HP; 151–159: full heal; 161–169: +5 gold; 170: +1 attack; 171–179: +10 HP; 180: +1 defense; 190: +1 gem; 200: +2 gems and a news line.
- New day (not resurrection) resets the hunting turns. Dragon kill removes dog, bow, arrows and the bone need.

## Settings
| Setting | Description | Default |
|---|---|---|
| huntingturns | Hunting turns per day | 5 |
| dogcost | Dog price (gold) | 250 |
| bowcost | Bow price (gold) | 50 |
| arrowcost | Price per arrow (gold) | 5 |
| bonecost | Bone price (gold) | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| usedhuntingturns | Hunts used today | 0 |
| hasdog | Owns a dog | 0 |
| hasbow | Owns a bow | 0 |
| arrows | Arrows carried | 0 |
| feedbone | Dog needs a bone | 0 |

## Hooks
- `forest`: nav link.
- `newday`: reset hunting turns.
- `dragonkill`: remove equipment.

## Database & files
No tables. Page logic is in `modules/lib/poveas.php`, included by `poveas_run()`.

## Notes
- The arrow quantity (POST field `buy`) is checked for `< 1` but not for being a whole number, so values like `1.5` buy fractional arrows.
- `op=hunt` does not recheck the daily turn limit or dog/bow ownership; it relies on the nav only being offered when allowed.
- Forest fights (−1) and charm can go below zero.
- Reads an undefined `arrows` module setting (unused).
