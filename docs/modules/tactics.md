# Tactical Studio

`classic-lotgd/tactics.php` · **Category:** Village · **Version:** 1.1 · **Author:** Chris Vorndran
**Requires:** None
**Source:** tactics.zip from dragonprime-reborn.ca

## Summary
An opt-in statistics service: after signing up, a player's forest searches are counted by type (normal, slumming, thrillseeking, suicidal) and shown as percentages and ratios.

## Resurrection compatibility
**Not planned for conversion.** Opt-in stats of search types.

## What it does
- "Tactical Studio" in the fight section of the village set in `tloc`.
- **Sign Up** (one-time, cannot be undone): sets `active`.
- While active, every forest search (`forest.php?op=search`, with `type` slum/thrill/suicide or none) increments the total and the matching counter.
- **Check Statistics**: a table with each type's share of all searches and the ratio of each type to each other type. If `wipe` is on, players can reset their counters.

## Settings
| Setting | Description | Default |
|---|---|---|
| wipe | Allow users to wipe their stats? | 1 |
| tloc | Location of the Tactical Studio | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| active | Are this user's tactics being recorded? | 0 |
| total | Total searches | 0 |
| search | Normal searches | 0 |
| slum | Slumming searches | 0 |
| thrill | Thrillseeking searches | 0 |
| suicide | Suicidal searches | 0 |

## Hooks
- `header-forest` – counts searches.
- `village` – studio nav.
- `changesetting` – follows a village rename.

## Database & files
None.

## Notes
- The "Slumming" row of the ratio table uses undefined variables (`$search`, `$thrill`, `$suicide`), so it always shows 0.
- The counter name is taken from the `type` query parameter, so an unexpected type value would create a new pref; core forest links only use the three known types.
- Leaves a `debug()` call that prints the total to superusers with debug output on.
