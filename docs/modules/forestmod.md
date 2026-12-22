# Forst Modification inspired by XChrisX

`classic-lotgd/forestmod.php` · **Category:** Forest · **Version:** 1.02 · **Author:** Oliver Brendel
**Requires:** None
**Source:** forestmod.zip from dragonprime-reborn.ca

## Summary
Convenience navs in the forest: a "Complete Healing" link that heals without visiting the healer, and "till the end" search links that fight a forest creature automatically to the finish. Written for DragonPrime 1.1.0; for 1.1.1 and later the author's `forestmod_new` is the replacement.

## Resurrection compatibility
**Not planned for conversion.** The 1.1.0 version of `forestmod_new`, the same author's forest navs for 1.1.1 and later.

## What it does
- Adds an "Actions" section to the forest navs:
  - **Complete Healing (X gold)**: shown when hurt and able to pay. Cost uses the core healer formula, log(level) x (missing HP + 10), times the `healmultiply` hook result. Heals to max HP plus any Tynan bonus HP (`tynan` module pref `hitpoints`), deducts the gold, and returns to the forest ("Marco, the flying healer").
  - **Slumber / Seek out / Thrillseeking (till the end)**: shown with forest fights left (Slumber only above level 1). Each runs a copy of forest.php's search code inside the module: a chance of a forest special event, otherwise one forest fight is used, a creature is picked (Slumber -1 level, Thrillseeking +1 level with +10% gold and experience), and the battle runs with `auto=full` (all rounds at once). Victory/defeat use the core forest outcome functions.

## Settings
None.

## Player preferences
None.

## Hooks
- `forest`: adds the Actions navs.

## Database & files
Reads `creatures`. Includes core `lib/forest.php`, `lib/events.php`, `battle.php`, `lib/forestoutcomes.php`.

## Notes
- The fight code is a copy of 1.1.0's forest.php, so it does not follow later core or module changes to the forest search (and its handling of things like multiple enemies differs from 1.1.1+).
- After a defeat it still calls `forest(true)`, so forest navs are added on the same page as the death message.
- A "suicide" fight branch exists but no nav uses it (and `$extrabuf` vs `$extrabuff` is a typo there).
- The healing step doesn't check the gold again; it counts on the link only being shown when the player can pay.
