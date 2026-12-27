# Raimus' Aide

`classic-lotgd/raide.php` · **Category:** Alley · **Version:** 1.1 · **Author:** Spider
**Requires:** `darkalley` must be installed (install refuses otherwise)
**Source:** darkalley.zip from dragonprime-reborn.ca

## Summary
A Dark Alley shop where players buy favour with Ramius (spelled "Raimus" in the module) for gold. There is no daily limit.

## Resurrection compatibility
**Not planned for conversion.** A small shop that sells favour with Ramius for gold in the Dark Alley (`darkalley`), which is not planned.

## What it does
- Adds "Raimus' Aide's House" under "Shady Houses" in the Dark Alley.
- The house shows a comment based on the player's current favour (below 30, below 100, below 200, or 200+).
- Purchase options, available any number of times:
  - 5 favour for 1000 gold
  - 10 favour for 1950 gold
  - 20 favour for 3700 gold
- If the player cannot afford the chosen option, the Aide scolds them and nothing happens.
- "Return to the Alley" goes back to `darkalley`.

## Settings
None. Prices and amounts are hard-coded.

## Player preferences
None.

## Hooks
- `darkalley` — adds the house link.

## Database & files
None.

## Notes
- No daily or per-DK limit: a rich player can buy unlimited favour and skip the graveyard entirely.
- "Raimus" is a misspelling of the core NPC Ramius throughout.
