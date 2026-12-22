# Circulum Vitae - Dwellings Coffer Emptier

`classic-lotgd/circulum_dwcoffer.php` · **Category:** Circulum Vitae · **Version:** 1.0 · **Author:** Roman Koellges (Dilbert166), based on Circulum Vitae - Additional Turns by Oliver Brendel
**Requires:** circulum (no version given)
**Source:** circulum_dwcoffer.zip from dragonprime-reborn.ca

## Summary
A helper for the Circulum Vitae rebirth system that empties the gold and gems in all dwellings the player owns when they are reborn, so wealth cannot be parked in a house across a reset. The dwellings themselves are kept.

## Resurrection compatibility
**Not planned for conversion.** This helper only makes sense inside the Circulum Vitae rebirth system, which is left unconverted with all its add-ons.

## What it does
- Whenever the player confirms any reward in the Secret Cave, it sets `gold = 0, gems = 0` on every row in the `dwellings` table whose `ownerid` is the player.
- It does not add an entry to the reward list; it acts on every rebirth.

## Settings
None.

## Player preferences
None.

## Hooks
- `circulum-chosen`: empties the player's dwelling coffers.

## Database & files
Updates the `dwellings` table (from the Dwellings module), which must exist.

## Notes
- The `requires` entry has no version number before the description, so the version check may not behave as intended.
- If the Dwellings module is not installed the UPDATE fails against a missing table.
