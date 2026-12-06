# Foilwench

`modules/foilwench.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

## Summary
Classic forest special: an old woman offers to teach the player's specialty in exchange for a gem.

## What it does
- Forest event (chance 100). If the player has no specialty, she just tells them to choose one and the event ends.
- Otherwise: give a gem for +1 level/use in your specialty (via `increment_specialty`), or refuse. Offering a gem you don't have gets you thrown out with no penalty.
- Text colour follows the specialty's colour from the `specialtycolor` hook; the specialty name comes from `specialtynames`.

## Settings
None.

## Player preferences
None.

## Hooks
- `forest` (event hook) — chance 100.
- Calls `specialtycolor` and `specialtynames`.

## Database & files
None.
