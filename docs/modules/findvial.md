# Find Vial

`classic-lotgd/findvial.php` · **Category:** Forest Specials · **Version:** 1.4 · **Author:** Ozental Gimwald
**Requires:** None
**Source:** findvial.zip from dragonprime-reborn.ca

## Summary
A forest/travel event with a glowing bottle by the roadside and five choices, with small random rewards and penalties, some depending on the player's race.

## What it does
Random event in the forest and while travelling (weight 100 each). Choices:
- **Quaff it**: 50% lose half of current HP; 50% gain 40% of current HP (can exceed max HP).
- **Pick it up**: the player drinks it; success if `e_rand(0, X) <= 1` with X = max(5, ceil(DKs/5)) (about 33% up to 25 DKs, lower above). Success: +2 charm; otherwise no effect.
- **Kick it away** (1–6 roll):
  - 1–3: lose one forest fight (if any left).
  - 4: nothing.
  - 5: find level x 10 to level x 40 gold, but lose one forest fight.
  - 6: find one gem.
- **Examine it further** (by race; race names are hard-coded):
  - Dwarf: +20 HP.
  - Elf: -1 charm (not below 0).
  - Human: 50% +100 experience, 50% nothing.
  - Troll: +1 forest fight, +2 forest fights, or +2 forest fights and -1 charm (equal odds).
  - Any other race: nothing.
- **Leave it alone**: nothing.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `travel` (chance 100).
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- In the "kick, find a gem" outcome `specialinc` is not cleared, so the next forest page shows the vial again and the player can choose again (another chance at a gem or other outcome).
- The "below 0 becomes 1" HP guard after quaffing can never trigger; a player with 1 HP is left at 0.
- Race checks only know the core races Dwarf, Elf, Human and Troll.
