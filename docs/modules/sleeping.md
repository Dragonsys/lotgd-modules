# Sleeping Dwarf

`classic-lotgd/sleeping.php` · **Category:** Forest Specials · **Version:** 1.3 · **Author:** Robert - Coverted by: Arune
**Requires:** None
**Source:** NB-Core/modules, _old_dragonprime_snapshot (sleeping098.zip)

## Summary
A tiny forest event: the player finds a sleeping dwarf and always walks away with some level-scaled gold. No choices, no risk.

## Resurrection compatibility
**Not planned for conversion.** A tiny forest event that always gives some gold, with no choices or risk.

## What it does
- Forest special event (weight 100). The player always gains gold; `min` = level × `mingold`, `max` = level × `maxgold`:
  - 40%: steals a random amount between min and max.
  - 40%: the dwarf wakes and runs, dropping the minimum.
  - 20%: the dwarf rolls over; the player gets the maximum.
- The gain is written to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to steal (times level), range 4–20 step 2 | 10 |
| maxgold | Maximum gold to steal (times level), range 25–60 step 5 | 30 |

## Player preferences
None.

## Hooks
- Event hook `forest`: chance 100.

## Database & files
None.

## Notes
- `e_rand(1,5)` is used with a `case 6` that can never occur, so the odds are 2/5, 2/5, 1/5 as above.
- The gold amount is interpolated into the `output()` text, so every amount creates a separate translation string.
