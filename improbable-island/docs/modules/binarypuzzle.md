# Binary Puzzle Thing

`improbable-island/modules/binarypuzzle.php` · **Category:** Improbable · **Version:** 2010-02-02 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished prototype of a switch puzzle. Players toggle eight binary switches toward a goal number, but there is no win condition or reward. Not meant for live use.

## What it does
- Adds "Play Binary Puzzle Thing" to every village.
- **Start:** eight switches worth 1, 2, 4 ... 128 are shuffled, eight random "clue" numbers are generated, and a random goal between 129 and 255 is shown.
- **Switch:** clicking a switch (shown as 0 or 1) toggles it. A clue is highlighted green when the switches' total equals it.
- Nothing happens when the goal is reached; there is no reward, cost or daily limit.

## Settings
| Setting | Description | Default |
|---|---|---|
| played | Total coins played (unused) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| switches | Player's switches array | array() |
| clues | Player's clues array | array() |
| bestmoves | Player's lowest number of moves (unused) | 0 |

## Hooks
- `village` – adds the puzzle link in every village.

## Database & files
None.

## Notes
- Runs on stock core; nothing Improbable Island specific beyond the "Back to the Outpost" wording.
- Clue generation uses `$bottomrange` but assigns `$bottomrance` (typo), so every clue is a random number from 0 up to its upper bound.
- `shuffle()` renumbers the switches 0–7, while the switch links use those keys; this works but the original 1–8 keys are lost.
- The goal is passed in the query string; forced navigation stops players from editing it, and it has no effect anyway.
