# The RSP Mutant

`improbable-island/modules/rspmutant.php` · **Category:** Forest Specials · **Version:** 2008-11-09 · **Author:** Markus Wienhoefer, Improbable changes by Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A forest event where a three-armed Mutant challenges the player to rock-paper-scissors for gold. It is the classic "RSP Gnome" event rewritten for Improbable Island and runs on stock core.

## What it does
- Forest random event (chance 100). The player can talk to the Mutant or leave; after talking, play or run.
- The game is first to 2 points; ties replay. The Mutant's choice is random (1 in 3 each).
- **Win:** gain 10–30 × level gold (random 1–3 × level × 10).
- **Lose:** lose the same kind of amount, capped at the gold the player carries (nothing if they have none).
- No daily limit beyond the event's normal frequency; no turns used.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| playerpoints | Player's points in the current game | 0 |
| gnomepoints | Mutant's points in the current game | 0 |

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None. Writes debuglog entries for wins and losses.

## Notes
- Points are reset at the start and end of each game.
- The prefs still use the original "gnome" names.
