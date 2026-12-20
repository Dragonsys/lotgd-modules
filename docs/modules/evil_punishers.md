# The Evil Punishers - Swifter and Sharper

`classic-lotgd/evil_punishers.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** alignment 1.72
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
An "evil" counterpart to the Punishers forest event: in the village of Kirigakure a band of evil ninja (ANBU) attacks good-aligned players, ignores neutral ones and heals evil ones. Elsewhere it hands off to the normal `punishers` module if that is active.

## Resurrection compatibility
**Not planned for conversion.** The mirror of `punishers` that only runs in a village named "Kirigakure" (a Shinobi Legends village).

## What it does
- Forest event, weight 50.
- If the player is **not** in Kirigakure (hard-coded): it runs `punishers_runevent()` from `modules/punishers.php` when that module is active, otherwise shows a harmless "noises passing by" message.
- In Kirigakure: "STOP, don't move!" with choices:
  - **Stand and wait**, or **Run away**. Running only succeeds if `e_rand(1, level)` equals the `level` setting (default 10), so players below that level can never escape, and above it the chance is 1 in their level. A successful escape may cost one forest fight (50%).
  - Then by alignment (from the alignment module's `evilalign`/`goodalign`): **good** players must fight; **neutral** players are let go; **evil** players are praised and healed to full HP.
- The fight: "<name> members" with level +1–3 and attack/defense/HP scaled by level and DKs. With a 1-in-`overwhelm` chance (default 6) the leader (`chiefname`) joins (name and weapon change). A "Kunais!" buff hits the player for 1–5 damage per round for 2 rounds.
- **Win:** no experience, news line. **Lose:** lose `experienceloss`% experience (default 10) and all gold, news line, link to the Shades.
- Superusers with SU_DEVELOPER get an escape link in the fight.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Coloured name of the organisation | `4A`$N`2B`4U |
| level | Level at which the player might escape (2–15) | 10 |
| overwhelm | 1 in x chance they are really strong | 6 |
| chiefname | Name of the overwhelming leader | Mistress Kayla (coloured) |
| experienceloss | Percent of experience lost on defeat | 10 |

## Player preferences
None.

## Hooks
- Event hook `forest`, chance 50.

## Database & files
Includes `modules/alignment/func.php` and, outside Kirigakure, `modules/punishers.php`.

## Notes
- Expects the Shinobi Legends versions of `modules/alignment/func.php` and `modules/punishers.php`; the repo has different files at both paths.
- The code comment says the location check is for places where the event should be "suppressed", but it actually means the event only happens in Kirigakure.
- The leader's extra HP/attack/defense are calculated after the creature array is built and never applied, so the "overwhelming" fight is only a name change.
- `if (e_rand(1,3))` is always true, so the Kunai buff is always applied.
- On defeat it does not call `forestdefeat()` or set `alive` to false itself.
- The admin escape op is named `hilfeichbineinadminholtmichhierraus` (German: "help I'm an admin get me out of here").
