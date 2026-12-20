# Companion Heal

`classic-lotgd/companionheal.php` · **Category:** Forest · **Version:** 1.1 · **Author:** Qwyxzl
**Requires:** None (needs core companions, 1.1.1+)
**Source:** companionheal.zip from dragonprime-reborn.ca

## Summary
Lets players heal their companions at the forest Healer's Hut, using the same pricing formula as the core mercenary camp.

## Resurrection compatibility
**Not planned for conversion.** The game's own Healer's Hut already heals companions with the same price formula and texts, so the module would only add a second copy of the same offer. The core version is also protected against replayed forms, while this one trusted the price from the address.

## What it does
- **Healer's Hut** footer: a "Heal Companions" section lists each wounded companion that can be healed, priced at round(ln(level + 1) x (missing HP + 10) x 1.33) gold.
- Choosing one restores that companion to full hit points and takes the gold; with too little gold the healer swings its staff at you and nothing happens. "Continue" returns to the healer (keeping the `return` parameter).
- Companions flagged `cannotbehealed` are not listed.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-healer`: companion heal navs.

## Database & files
None.

## Notes
- The price is computed when the nav is built and passed in the link; it relies on forced navigation for integrity.
- No check that the companion still exists or is still wounded when the link is used (e.g. after a fight in another tab).
