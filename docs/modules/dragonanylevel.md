# Dragon Any Level

`modules/dragonanylevel.php` · **Category:** Forest · **Version:** 0.0.1 · **Author:** MarcTheSlayer and Dragonprime Development Team
**Requires:** None
**Source:** dragonanylevel_v0.0.1.zip from dragonprime-reborn.ca

## Summary
Lets players seek out the Green Dragon before level 15.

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
