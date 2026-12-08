# Specific Map Location

`improbable-island/modules/specificmaplocation.php` · **Category:** Map · **Version:** 2008-11-09 · **Author:** Dan Hall
**Requires:** None declared (needs worldmapen)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A one-off "Cig Rush" treasure hunt: ten boxes of cigarettes (gems) are hidden at fixed world map coordinates, and the first player to step on each square gets 100 gems. It needs the worldmapen module; apart from that it uses only stock functions.

## What it does
- On every world map step (`worldnav`), checks the player's `worldXYZ` from worldmapen against ten hard-coded squares: 14,37 · 6,33 · 17,31 · 25,26 · 7,21 · 22,20 · 14,17 · 3,9 · 22,6 · 4,3 (all on level 1).
- If that box has not been found yet (setting still "Nobody"), the player gets 100 gems and their name is stored as the finder.
- Once all ten are found the module does nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| finder1 … finder10 | Who found box 1 … box 10 | Nobody |

## Player preferences
None.

## Hooks
- `worldnav` – checks the player's map position for a box.

## Database & files
None.

## Notes
- The coordinates are hard-coded for Improbable Island's map; on another map they need editing in the source.
- The file `require_once`s `common.php` and `modules/worldmapen.php` at load time, which is unusual for a module.
- To rerun the hunt, reset the ten settings to "Nobody".
- Two players arriving at the same moment could both be paid (no locking).
