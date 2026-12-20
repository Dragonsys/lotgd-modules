# LadyLake

`classic-lotgd/ladylake.php` · **Category:** Forest Specials · **Version:** 1.03 · **Author:** Excalibur & Strider of OGSI / Legendgard
**Requires:** None
**Source:** ladylake.zip from dragonprime-reborn.ca

## Summary
A forest event at a sacred lake: the player can gaze at their reflection, which tells them their charm and may raise or lower it, or toss in a gold coin for a small random reward or penalty.

## What it does
Forest event with weight 100, no daily limit. Choices:
- **Reflect** (shows the player's charm value): 1/3 – nothing else; 2/15 – +2 charm; 1/5 – +1 charm; 1/5 – -1 charm (not below 0); 2/15 – -3 charm (not below 0).
- **Toss in a coin** (costs 1 gold and 1 turn; with no gold, just the turn): 25% each –
  - +1 gem.
  - "Faerie Graces" buff: double attack for 4 rounds.
  - The elf thief LoneStrider appears: Elf players gain 1 charm; others lose 1–4 gems if they have more than 5.
  - A swarm of biting faeries: a 3-round buff that damages the player (one bite per level, 0 to 1+DK/10 damage each).
- **Return to Forest**: costs 1 turn.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – fixed chance 100.

## Database & files
None.

## Notes
- "Return to Forest" with 0 turns does not clear `specialinc`, so the player stays in the event.
- Turn costs are not checked in the coin branch, so turns can go to -1.
- `debuglog("lost %s gems at the pool",$gemloss)` passes the amount as the debuglog target, so the log entry has a literal `%s`.
- The faerie buff's schema is `modules-ladylake` (typo) instead of `module-ladylake`.
