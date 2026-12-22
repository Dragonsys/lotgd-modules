# Gems Inbank

`classic-lotgd/gembank.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** Haku/CHicu
**Requires:** bankmod 1.1 (Spider)
**Source:** gembank.zip from dragonprime-reborn.ca

## Summary
Tiny display add-on for Spider's bank module: shows the number of gems the player has stored in the bank next to their gems in the character stats.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this display add-on.

## What it does
- While the player is alive, the "Gems" line under Personal Info becomes e.g. `5 (12)`, where the number in brackets is the `gemsinbank` pref of the `bankmod` module. Nothing is added when no gems are banked.

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats`: appends banked gems to the Gems stat.

## Database & files
None. Reads `bankmod`'s `gemsinbank` pref.

## Notes
- No issues found.
