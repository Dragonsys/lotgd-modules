# The Punishers - Swift and Sharp

`classic-lotgd/punishers.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** alignment 1.72
**Source:** punishers.zip from dragonprime-reborn.ca

## Summary
A forest event where a vigilante group (default "ANBU") stops the player and reacts to their alignment: evil players must fight, neutral ones are let go, good ones are healed.

## Resurrection compatibility
**Not planned for conversion.** A vigilante event that forces evil players into a fight is the same kind of punishment as the jail set, so I'm leaving it out.

## What it does
- Forest event, weight 50. A voice orders the player to stop: **Stand and wait** or **Run away**.
- **Running**: rolls 1–player level; the player escapes only if the roll equals the `level` setting exactly (default 10). Players below that level can never escape; at or above it the chance is 1 in level. An escape may cost one forest fight (50%). Failing to escape leads to the same outcome as standing.
- **Outcome by alignment** (thresholds from the `alignment` module's `evilalign`/`goodalign` settings):
  - Evil: a fight. With 1 in `overwhelm` chance (default 6) the leader (`chiefname`) joins, adding extra HP, attack and defense scaled by dragon kills.
  - Neutral: they warn the player and leave.
  - Good: they praise the player and fully heal them.
- **Fight**: the group has attack/defense of level + dragon kills + 1..level, and HP of level×10 + 50 + extra. A "Kunais!" buff deals 1–5 extra damage per round. Victory gives no experience, only a news line. Defeat costs `experienceloss`% experience (default 10) and all gold on hand, with a news line.
- Developers (`SU_DEVELOPER`) get an "Escape to Village" nav during the fight.
- In the location "Rice Field Country" (hard-coded for the author's game) the event is replaced by a harmless message, or by `evil_punishers` if that module is active.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Coloured name of the organization | ANBU |
| level | Level at which the player might escape (2–15) | 10 |
| overwhelm | 1 in x chance the leader joins (2–25) | 6 |
| chiefname | Name of the leader | Kakashi |
| experienceloss | Percent of experience lost on defeat | 10 |

## Player preferences
None.

## Hooks
- Event hook `forest` (weight 50).

## Database & files
No tables. Includes `modules/alignment/func.php`.

## Notes
- `if (e_rand(1,3))` is always true, so the Kunai buff is applied every round.
- The escape check (`switch` on an exact match with `level`) is likely not what the author intended; most low-level players cannot escape.
- On defeat the module does not set `alive` to false itself, unlike most forest fight events.
- The "Rice Field Country" location check is author-specific and harmless elsewhere.
