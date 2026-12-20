# Dragon Any Level

`classic-lotgd/dragonanylevel.php` · **Category:** Forest · **Version:** 0.0.1 · **Author:** MarcTheSlayer and Dragonprime Development Team
**Requires:** None
**Source:** dragonanylevel_v0.0.1.zip from dragonprime-reborn.ca

## Summary
Lets players seek out the Green Dragon before level 15.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Its only job is a "Seek Out the Green Dragon" link below level 15. Resurrection's routes refuse that: `lib/forest_combat.php` throws when the player is below level 15 (or has already seen the dragon today), and `resurrection_dragon_authority()` in `lib/dragon_combat.php` throws for `level < 15`. Making it work would mean changing the core.

## What it does
- In the forest, players at or above `level` (default 15) who are not level 15 and have not seen the dragon today get the "Seek Out the Green Dragon" nav (the core already shows it at level 15). The forest-location check is copied from the core so it only appears in valid forest locations.

## Settings
| Setting | Description | Default |
|---|---|---|
| level | Which level the Dragon link shows up at | 15 |

## Player preferences
None.

## Hooks
- `forest` – adds the dragon nav.

## Database & files
None.

## Notes
- With the default of 15 the module does nothing; lower the setting to enable it.
