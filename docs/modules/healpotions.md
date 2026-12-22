# Heal Potions

`classic-lotgd/healpotions.php` · **Category:** Potions · **Version:** 1.0 · **Author:** CortalUX
**Requires:** potionshop 1.0, potions 1.43
**Source:** healpotions.zip from dragonprime-reborn.ca

## Summary
Adds healing potions (from Lonny's `potions` module) to CortalUX's Magical Potion Shoppe. Price scales with level and max HP, but is zero at level 1.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this potion add-on out.

## What it does
- Adds a "Healing Potions" entry to the potion shop list.
- Price = ln(level) x max HP + ln(level) x 10 gold, rounded.
- In stock while the player holds fewer than 5 potions (the `potions` module's `potion` pref); otherwise "Out of Stock".
- Buying takes the gold and adds 1 to the `potions` module's potion count. Using the potion is handled by the `potions` module.

## Settings
None.

## Player preferences
None (writes the `potion` pref of the `potions` module).

## Hooks
- `potionshop-list`: adds the shop entry.
- Calls `potionshop-navs` on the purchase page.

## Database & files
None. Readme: `modules/healpotions/readme.txt`.

## Notes
- At level 1, ln(1) = 0 so the price is 0 and potions are free. The fallback meant for this case assigns `$potioncost` (dragon kills x 5), which is never used.
- The purchase page doesn't check the 5-potion limit again; it counts on the shop only offering the link when the potion is in stock.
- `healpotions_form()` is dead code copied from a spy potion (never called); it would put unescaped POST input into SQL.
