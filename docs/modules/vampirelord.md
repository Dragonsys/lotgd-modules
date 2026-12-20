# Vampire Lord

`classic-lotgd/vampirelord.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** genmac
**Requires:** None
**Source:** vampirelord.zip from dragonprime-reborn.ca

## Summary
A forest event where the player can visit a vampire lord's castle once and beg for strength, vitality or wealth, at the cost of permanent max hit points. As shipped the file cannot be loaded because it defines the same function twice.

## What it does
- Forest event, chance 100. The player can follow a dark path or turn away.
- At the castle the player can beg for:
  - **Strength**: + (level / 2 + 1) attack.
  - **Vitality**: intended + (level / 2 + 1) defence.
  - **Wealth**: + level x level x 100 gold.
  - Each costs level x 1.5 **max** hit points permanently.
- After one visit (pref `visited` = "yes"), the path shows a "seems familiar" message and the player can only turn away. This is never reset.

## Settings
None.

## Player preferences
None declared. The code stores `visited` ("yes" after the first visit).

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- **Broken:** `vampirelord_install()` is declared twice (the second was meant to be `vampirelord_uninstall`). PHP stops with "Cannot redeclare function", so the module cannot be installed or loaded, and there is no uninstall function.
- The vitality option adds to `$session['user']['defence']` (misspelled), which is not an account field, so it would have no effect.
- Max HP loss is permanent and has no lower bound.
