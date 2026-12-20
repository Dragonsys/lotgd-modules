# Specialty - Telekinesis

`classic-lotgd/specialtytelekinesis.php` · **Category:** Specialties · **Version:** 1.2 · **Author:** Crazed Lady
**Requires:** None
**Source:** Specialties__specialtytelekinesis.zip from dragonprime-reborn.ca

## Summary
A mind-over-matter specialty (code `TK`) built from the core Dark Arts module, available to everyone. Its uninstall routine wipes the wrong specialty.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code TK); core accepts only DA/MP/TS. Details: lib/newday_daily.php:96-97 throws "Invalid bundled identity" for any specialty other than DA/MP/TS; lib/specialty_onboarding.php:13-21 offers only the three bundled specialty modules, and lib/specialty_combat.php:58-62 has combat skills only for DA/MP/TS. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** always offered at new day.
- **Fight skills:**
  - Psychic Boom (1) – level/3+1 minions, up to level/2+1 damage, 2 rounds.
  - Mind Blast (2) – one hit of attack x1.5 to x3 (no round count set).
  - Psychic Assault (3) – sets enemy damage x1.5 for 4 rounds (this makes the enemy hit harder).
  - Telekinetic Barrage (5) – damage values of attack x2.5–4 but no minion count, 5 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + `specialtybonus`.
- **Dragon kill:** skill and uses reset.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Telekinesis | 0 |
| uses | Uses of Telekinesis allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `TK`, colour `` `q ``.
- `dragonkill` – resets skill/uses.

## Database & files
No tables. Install migrates an old `accounts.telekinesis` column and converts every account with specialty `1` to `TK`.

## Notes
- **Uninstall bug:** clears specialty `DA` (Dark Arts) instead of `TK`, so uninstalling removes every Dark Arts player's specialty and leaves Telekinesis players on a dead code.
- Install rewrites specialty `1` to `TK` (as Profit Skills and Summoner also do). The uses-migration branch checks for a `darkartuses` column but then reads `telekinesisuses`, so it would fail.
- Buffs reuse the Dark Arts buff names `da1`–`da5`, so they overwrite real Dark Arts buffs if both exist.
- Psychic Assault is harmful to the player as written; Barrage likely does no damage.
