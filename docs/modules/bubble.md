# Bubble

`classic-lotgd/bubble.php` · **Category:** Forest Specials · **Version:** 1.0 (declared as `ver`) · **Author:** Kalazaar
**Requires:** None
**Source:** bubble.zip from dragonprime-reborn.ca

## Summary
A mostly harmful forest event based on the "bubbles of evil" from the Wheel of Time books. Most outcomes cost experience, turns, or gold and gems.

## What it does
Forest special event (weight 50), no choices. A 1–13 roll:
- 4 in 13: a playing-card Queen approaches, then collapses – nothing happens.
- 6 in 13: the Queen grabs you – lose 10% of experience.
- 1 in 13: ghosts knock you out – if you have 6 or more forest fights left, they are cut to 5.
- 2 in 13: invisible fingers rob you – all gold is lost and 10% of gems.

Every outcome adds a news line "... came into contact with a evil bubble!?!" and returns the player to the forest.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 50).

## Database & files
None.

## Notes
- `$op==httpget('op')` is a comparison rather than an assignment; `$op` is always empty so the event still runs (with an undefined-variable notice).
- Experience and gem losses are not rounded, so they can leave fractional values (gems is an integer column, so it is truncated on save).
- Module info uses `ver` instead of `version`, so the module manager shows no version.
