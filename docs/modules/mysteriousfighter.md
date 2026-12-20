# mysteriousfighter

`classic-lotgd/mysteriousfighter.php` · **Category:** Forest Specials · **Version:** 0.85 · **Author:** ThriceBornPhoenix
**Requires:** None
**Source:** mysteriousfighter.zip from dragonprime-reborn.ca

## Summary
A comic forest event parodying the 8-bit Theater web comic: a dim red-armoured fighter is looking for his lost friends. Helping him gives a random good or bad outcome.

## What it does
- Forest special event, weight 100.
- Choices: talk to him or escape. After talking: offer to help or go on your way. Escaping just ends the event.
- Helping rolls 1-6:
  1. Thief: if the player has more than 10 gold, loses a random 1..all of it.
  2. Red Mage: experience x1.04 (the intended "+1 use of three specialties" branch is disabled, see Notes).
  3. Black Mage: 1 in 3 chance hitpoints are halved.
  4. White Mage / Black Belt (50/50): buff "Protect" (defmod 2, 10 rounds) or "Counter" (damage shield 2, 10 rounds).
  5. Lost: -1 forest turn.
  6. Garland runs past: nothing happens.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`, chance 100.

## Database & files
None.

## Notes
- The specialty branch checks `is_module_active("specialtythiefskills" && "bob" == "dog")`, which is always false, so it is dead code.
- The help outcome adds no navigation and leaves `specialinc` set; core forest.php clears it and shows the forest when no navs exist, so the player is not stuck.
- Turn loss can drive turns below 0. Experience and hitpoints become floats.
- Calls `page_header()` inside the event.
