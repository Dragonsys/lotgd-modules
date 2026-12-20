# Instant Banking

`classic-lotgd/instabank.php` · **Category:** Forest · **Version:** 20080918 · **Author:** Kevin Hatfield - Arune (options by sixf00t4), modified by MarcTheSlayer
**Requires:** None
**Source:** instabank.zip from dragonprime-reborn.ca

## Summary
Adds "Eagle Banking" links to the forest so players can deposit gold into the bank without walking back to the village.

## Resurrection compatibility
**Not planned for conversion.** The older version of `bankeagle`, which replaces it; keep `bankeagle`.

## What it does
- In the forest, when the player carries gold: "All Gold", and "Keep 100/500/1000 gold" if they have more than that amount.
- The chosen amount is moved to `goldinbank` instantly and free of charge; the page reports the new balance (or remaining debt) and shows the forest navs again.

## Settings
None.

## Player preferences
None.

## Hooks
- `forest` – banking navs.

## Database & files
None.

## Notes
- Removes the risk of carrying gold in the forest, which some servers consider a balance change.
