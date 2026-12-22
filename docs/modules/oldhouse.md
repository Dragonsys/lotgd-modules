# The Old House

`classic-lotgd/oldhouse.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None (staff names from `stafflist` if active)

## Summary
A haunted-house village location for a holiday/Halloween town. Players explore rooms for a random small reward or scare.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
Adds "The Old House" to the tavern section of the village nav in the configured village. The player enters and picks a room (door/parlor, archway/kitchen, corridor, or upstairs to the chamber's bed or bureau, or the study's chest or desk). Every room uses the same random table (1–10):

| Roll | Result |
|---|---|
| 1 | Find 1 gem |
| 2–4 | Find 100 gold |
| 5 | Meet a staff member in a costume; HP ×1.05 |
| 6 | Chocolates; +1 charm |
| 7 | Chased by a "dancing queen"; −1 charm, scared |
| 8 | Staff member jumps out; HP ×0.9 (min 1), scared |
| 9 | Decaying head; HP ×0.95 (min 1), scared |
| 10 | Icy hand; HP ×0.9 (min 1), scared |

Once scared (rolls 7–10), the player won't enter again until new day. The staff name is a random `stafflist` member with rank > 0, or the barkeep / "MightyE".

## Settings
| Setting | Description | Default |
|---|---|---|
| oldhouseloc | Where the old house appears | main village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| scaretoday | Has the user been scared already today | 0 |

## Hooks
- `changesetting` — follows a village rename.
- `newday` — resets `scaretoday`.
- `village` — adds the nav in the configured village.

## Database & files
None.

## Notes
- Only bad outcomes set `scaretoday`, so a player can keep re-entering as long as they roll 1–6. That is a 40% chance of a gem or 100 gold per visit with no daily cap.
- `oldhouse_scare()` returns an undefined `$args`, and `$city` in `run` is read from `ghosttown` but unused.
