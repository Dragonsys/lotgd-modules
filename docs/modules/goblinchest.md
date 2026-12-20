# Goblin Chest

`classic-lotgd/goblinchest.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Robert
**Requires:** None
**Source:** goblinchest.zip from dragonprime-reborn.ca

## Summary
Forest event: two goblins argue over a chest. Opening it gives a small reward or a minor mishap.

## What it does
- Forest special event (chance 100). **Open the Chest** or **Return to forest** (no effect).
- Opening, six outcomes each 1/6:
  - `gems` gems (default 1).
  - 1 gold.
  - Dark Cloud debuff: 10 rounds, defence x0.8, attack x0.9.
  - `mingold` gold (default 10).
  - A goblin bonks you: hitpoints x0.95.
  - `maxgold` gold (default 25).

## Settings
| Setting | Description | Default |
|---|---|---|
| gems | Gems found in the chest (1–10) | 1 |
| mingold | Minimum gold in the chest (1–25) | 10 |
| maxgold | Maximum gold in the chest (5–100) | 25 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- "Minimum" and "maximum" gold are paid as two fixed results; no random amount in between is ever rolled.
