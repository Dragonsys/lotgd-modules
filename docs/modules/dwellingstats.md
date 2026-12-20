# Dwelling Stats Display

`classic-lotgd/dwellingstats.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** SexyCook
**Requires:** dwellings 20060105, dwellings_pvp 1.022
**Source:** Dwellings__dwellingstats.zip from dragonprime-reborn.ca

## Summary
Adds a "Dwellings" block to the character stats showing how many finished dwellings the player owns, the gold and gems in their coffers and their guards.

## What it does
For players who own at least one occupied dwelling, the stats panel shows: number of dwellings, total gold and total gems in their coffers, and the total number of guards bought (from `dwellings_pvp`) with the shortest remaining guard contract ("N (X turns more)").

## Settings
None.

## Player preferences
None.

## Hooks
- `charstats` – adds the Dwellings stat block.

## Database & files
Reads the `dwellings` table and `dwellings_pvp` object prefs (`bought`, `run-out`) on every page view.

## Notes
The loop reuses `$i` in a nested loop; it works but runs a query per dwelling on every page load.
