# Stuck Dwarf

`classic-lotgd/stuckdwarf.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Robert
**Requires:** None
**Source:** NB-Core/modules, _old_dragonprime_snapshot (stuckdwarf098.zip)

## Summary
A tiny forest event: a dwarf hangs upside down in a snare and the player shakes gold out of him. Always a flat gold gain, no choices.

## Resurrection compatibility
**Not planned for conversion.** A tiny forest event that always gives a flat amount of gold.

## What it does
- Forest special event (weight 100). The player always gains gold (not level-scaled):
  - 20%: a random amount between `mingold` and `maxgold`.
  - 60%: exactly `mingold`.
  - 20%: exactly `maxgold`.
- The gain is written to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to steal, range 5–55 step 5 | 25 |
| maxgold | Maximum gold to steal, range 60–200 step 10 | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest`: chance 100.

## Database & files
None.

## Notes
- The default `maxgold` (50) is below the slider's minimum (60); saving the settings page will move it into range.
