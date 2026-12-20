# Moons

`classic-lotgd/moons.php` · **Category:** General · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
Flavour module that tracks up to three moons with their own lunar cycles and shows their phases. Other modules can react to moon cycles.

## What it does
- Each game day (`newday-runonce`) every active moon advances one day in its cycle, wrapping to 1. It then fires the `moon-cyclechange` hook (used by `caravan`).
- On a player's new day it prints each active moon's phase.
- In the village, forest and world-map journey descriptions it says which moons are visible and their phases. No moons are shown in the `racedwarf` underground village.
- Phase names by position in cycle: new (<12%), waxing crescent, half full, waxing gibbous, full (50–62%), waning gibbous, half full and waning, waning crescent.
- On install, each moon starts at a random place in its cycle if `moon1place` is unset.

## Settings
| Setting | Description | Default |
|---|---|---|
| moon1 | Is the first moon active | 1 |
| moon1name | Name of the first moon | Vordus |
| moon1cycle | Days in the first moon's cycle (10–60) | 23 |
| moon1place | Place in cycle | random on install |
| moon2 | Is the second moon active | 0 |
| moon2name | Name of the second moon | Erela |
| moon2cycle | Days in the second moon's cycle (10–60) | 43 |
| moon2place | Place in cycle | random on install |
| moon3 | Is the third moon active | 0 |
| moon3name | Name of the third moon | Lurani |
| moon3cycle | Days in the third moon's cycle (10–60) | 37 |
| moon3place | Place in cycle | random on install |

## Player preferences
None.

## Hooks
- `newday-runonce` — advances active moons and fires `moon-cyclechange`.
- `newday` — tells the player the moon phases.
- `village-desc`, `forest-desc`, `journey-desc` — describes visible moons.

## Database & files
None.

## Notes
- Other modules can read the `moonNplace`/`moonNcycle` settings; `caravan` hooks `moon-cyclechange`.
- `moons_runevent` and `moons_run` are empty stubs.
