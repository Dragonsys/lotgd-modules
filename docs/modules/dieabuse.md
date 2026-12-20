# Resurrection Abuse Protection

`classic-lotgd/dieabuse.php` · **Category:** General · **Version:** 1.0 · **Author:** Michael Tartre
**Requires:** None
**Source:** dieabuse.zip from dragonprime-reborn.ca

## Summary
Stops players from using a resurrection to get a full set of forest fights back: after a resurrection the player only gets the forest fights they had left when they died, minus a penalty.

## What it does
- Whenever a living player loads the village or starts a creature encounter, their current forest fights are saved.
- On a new day that is a resurrection, forest fights are set to the saved number minus `penalty` (default 6), not below 0. This replaces whatever the new-day code gave.

## Settings
| Setting | Description | Default |
|---|---|---|
| penalty | Penalty in forest fights for a resurrection | 6 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ff_left | Forest fights the user had when last seen alive | 0 |

## Hooks
- `newday` – on resurrection, sets turns to `ff_left` − `penalty`.
- `creatureencounter`, `village` – save the current turns while alive.

## Database & files
None.

## Notes
- The saved value is taken at the start of the fight that killed the player, so the turn spent on that fight is still counted as left.
- Because it overwrites turns, any extra turns other modules add in `newday` before this hook runs on a resurrection are lost.
