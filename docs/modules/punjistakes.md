# Punji Stakes

`classic-lotgd/punjistakes.php` · **Category:** Forest Specials · **Version:** 1.2 · **Author:** Peter Corcoran
**Requires:** None
**Source:** punjistakes.zip from dragonprime-reborn.ca

## Summary
A harsh trap event: the player walks into punji stakes and either dies, loses a random amount of hit points, or avoids them. No choices.

## Resurrection compatibility
**Not planned for conversion.** A trap event that only kills the player, takes hitpoints or does nothing.

## What it does
- Forest event and travel event, both weight 100 (high compared with most events).
- Roll 1–6:
  - 1: the player dies, losing all gold on hand and 10% experience; news line "X was caught in a punji stake trap".
  - 2–5: loses a random 1 to current HP hit points (can leave the player at 0 HP).
  - 6: the player notices the stakes and walks around them.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hooks `forest` and `travel` (weight 100 each).

## Database & files
None.

## Notes
- A 1-in-6 instant death on a weight-100 event is very punishing; consider lowering the weight by editing the install code.
- The non-fatal case can set hit points to exactly 0 without killing the player.
- Sets `specialinc` but never clears it; core clears it when no navs are added, but after the death case (which adds a "Daily News" nav) it stays set.
- Uses PHP `rand()` instead of the game's `e_rand()`.
