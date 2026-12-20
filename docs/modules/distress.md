# Damsel In Distress

`classic-lotgd/distress.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Joe Naylor and Matt Clift
**Requires:** None

## Summary
Simple forest special. The player finds a dead messenger with a plea for help and may storm one of three castles to rescue a prince or princess, with random good and bad results.

## What it does
- Forest event (chance 100). Choose Wyvern Keep, Castle Slaag, Draco's Dungeon, or ignore it. The location is flavour only; results roll 1-10 the same way for all three:
  - 1-4 (40%): rescue succeeds; one reward rolled 1-5: 1-2 gems; 1 to level x 30 gold; +10% experience; +2 charm; or +1 forest fight and full heal.
  - 5: a lonely troll(ess) in a chest. Trolls gain 1 forest fight and 1 charm; everyone else loses 1 forest fight and 1 charm.
  - 6: an old hag/man; lose 1 charm.
  - 7: a clumsy fop; nothing happens.
  - 8: you die (no gold or experience lost), news entry.
  - 9: you flee; lose 1 forest fight and HP drops to 10% of current (minimum 1).
  - 10: wrong room; fined all gold on hand.
- Text is gendered (male players rescue a princess, female players a prince).

## Settings
None.

## Player preferences
None.

## Hooks
- `forest` (event hook) — chance 100.

## Database & files
None.
