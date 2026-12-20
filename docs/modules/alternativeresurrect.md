# Alternative Resurrection

`classic-lotgd/alternativeresurrect.php` · **Category:** Shades · **Version:** 0.2 · **Author:** Maeher
**Requires:** None
**Source:** alternativeresurrect.zip from dragonprime-reborn.ca

## Summary
Replaces the death overlord's normal resurrection with one that does not grant a new day. The player comes back weakened: partial hitpoints, lost turns, lost charm and a short combat debuff.

## Resurrection compatibility
**Not planned for conversion.** The converted `otherwayresurrect` already does the same.

## What it does
- In the graveyard's favor menu the core "Resurrection" link is hidden. Players with at least 100 favor get a replacement "Resurrection (100 favor)" link.
- Resurrecting costs 100 favor, increments the resurrection counter and:
  - sets hitpoints to `hppercentage`% of max (default 1%, minimum 1 HP);
  - removes `turnslost` forest turns (default 2, not below 0);
  - removes `charmlost` charm (default 3) if the player has any charm;
  - applies a 15-round "Resurrection Side Effects" buff: attack modifier falls with level (`-1/28*level + 1 + 1/28`) and defense modifier is `1.4 - 0.004*charm`;
  - posts a news line.
- No new day is triggered, so turns, spells, buffs etc. are not refreshed.

## Settings
| Setting | Description | Default |
|---|---|---|
| hppercentage | Percentage of hitpoints restored upon resurrection (1–100) | 1 |
| turnslost | Number of turns lost upon resurrection | 2 |
| charmlost | Charm lost upon resurrection | 3 |

## Player preferences
None.

## Hooks
- `ramiusfavors`: blocks the core resurrection nav and adds its own.

## Database & files
None.

## Notes
- Charm is only checked for being above 0 before subtracting, so a player with 1 charm can drop to -2.
- The debuff's attack modifier goes below 1 from level 2 upward (about 0.5 at level 15).
