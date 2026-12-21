# Time Played Counter

`classic-lotgd/timeplayed.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
Estimates how long each character has been played and shows it on their bio. Low overhead; purely informational.

## Resurrection compatibility
**Not planned for conversion.** It only estimates and shows the time played in bios.

## What it does
- On every logged-in page hit, if the gap since the player's previous hit is under the login timeout, adds that gap to `countedtime` and +1 to `countedhits`.
- On the bio page shows "Estimated Time Played", e.g. "3 days". The estimate is the counted time plus the player's older, uncounted page hits (core `gentimecount` minus counted hits) multiplied by the average time per hit (or 10 seconds per hit while fewer than 100 hits are counted).
- If fewer than 100 hits have been counted and the account has more than 100 total hits, the bio shows "Too little data to build estimate."

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| countedtime | Actual time counted between hits (seconds) | 0 |
| countedhits | Number of hits counted so far | 0 |
| lastcountedhit | Time we last counted a hit (view only) | 0 |

## Hooks
- `everyhit-loggedin`: updates the counters.
- `biostat`: prints the estimate.

## Database & files
No tables. Reads `accounts.gentimecount`.

## Notes
- Writes up to three prefs on every page hit for every logged-in player.
