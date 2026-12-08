# Extra Random Forest Encounters

`improbable-island/modules/extrarandom.php` · **Category:** Experimental · **Version:** 2010-05-06 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Makes forest and graveyard monster selection less repetitive by drawing from a per-player "bag" of all creatures of the player's level, so the same creature does not come up again until most of the others have. Experimental but small.

## What it does
- When the core picks a creature (`choosebadguy`) whose level equals the player's level and whose id is above 1:
  - for forest creatures it uses the `forestqueue` pref, for graveyard creatures `graveyardqueue`;
  - if the queue is empty-ish (fewer than 2 entries) or built for another level, it is refilled with every creature id of that level flagged `forest=1` (or `graveyard=1`);
  - one id is drawn at random and removed from the queue, and that creature's row replaces the one the core chose.
- An older approach (re-rolling creatures seen in the last 8 fights, `lastcreatures` pref) is left commented out.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| forestqueue | Queue of creatures to send from the forest | array() |
| graveyardqueue | Queue of creatures to send from the graveyard | array() |
| lastcreatures | Recently seen creatures (unused, old code) | array() |

## Hooks
- `choosebadguy` (priority 10): replaces the chosen creature with one from the queue.

## Database & files
Reads `creatures`.

## Notes
- If no creature of that level has the flag, `array_rand()` gets an empty array and the follow-up query `WHERE creatureid = ` fails with an SQL error.
- The queue refills while one entry is still left, so that last creature is skipped for that round.
- It replaces the whole creature row, so any changes made by hooks that ran earlier on `choosebadguy` are lost.
- Uses only core tables; check that your core fires `choosebadguy` before relying on it.
