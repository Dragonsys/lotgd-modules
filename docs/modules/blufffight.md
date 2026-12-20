# Bluff Fight

`classic-lotgd/blufffight.php` · **Category:** Forest Specials · **Version:** 0.9 · **Author:** Keith, debugged by DaveS
**Requires:** None
**Source:** blufffight.zip from dragonprime-reborn.ca

## Summary
A forest event where a man in a Green Dragon costume guards a cave of treasure. Fighting him can give very large gold and gem rewards that grow with level and dragon kills; losing kills the player.

## What it does
- Forest event, weight 100. Choose to climb to the cave or leave.
- At the cave:
  - **Fight**: if a 1–100 roll is at least `chancetofight` (default 50) the "dragon" flees and the player takes the treasure at once; otherwise the player fights "The Green Dragon" (level 18, attack 2 × player attack, health 3 × player max HP). Winning gives the same treasure plus a news line; losing kills the player and takes all gold.
  - Treasure: gold between `mingold` and `maxgold` × level × (DKs+1) × 0.5, gems between `mingems` and `maxgems` × level × (DKs+1).
  - **Grab and Run**: lose 1 to current HP in damage, and gold is *set* to (`stolemingold`–`stolemaxgold`) × level.
  - **RUN**: nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| chancetofight | Percent chance to have to fight the dragon | 50 |
| maxgold | Max gold × level × ((DKs+1) × 0.5) | 500 |
| mingold | Min gold × level × ((DKs+1) × 0.5) | 100 |
| maxgems | Max gems × level × (DKs+1) | 2 |
| mingems | Min gems × level × (DKs+1) | 1 |
| stolemaxgold | Max gold × level for grabbing | 20 |
| stolemingold | Min gold × level for grabbing | 5 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None.

## Notes
- **Balance:** with default settings a level-15 player with 10 DKs can get 165–330 gems and up to 41,250 gold, and half the time without a fight. Lower the gem settings before enabling.
- Grab and Run can bring HP to exactly 0 without the player dying, and replaces the player's gold (it can go up as well as down).
- The fake dragon uses the key `creaturedefence` and the non-existent `$session['user']['defence']`, so its defence is not set as intended.
- Not translation ready.
