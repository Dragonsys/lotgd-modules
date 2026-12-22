# Specialty - CanadiaNinja

`classic-lotgd/specialtycanadianinja.php` · **Category:** Specialties · **Version:** Beta · **Author:** Soj Services
**Requires:** None
**Source:** Specialties__specialtycanadianinja.zip from dragonprime-reborn.ca

## Summary
A joke specialty (code `CN`) built around Tim Hortons coffee shop gags: timbit companions, stale coffee and an attack beaver. Available to everyone, no settings. Its install routine is a sloppy copy of the core Dark Arts migration and should be checked before use.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, and I am not planning a conversion. Only `DA`, `MP` and `TS` from the bundled modules are accepted as specialties, which rules out the code `CN`. Players are never offered it (`specialty_onboarding.php:14,98,111`), the fight code refuses its abilities (`specialty_combat.php:21-24`), and anyone who did end up with it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to any player without a specialty.
- **Fight skills** (cost in use points):
  - Mutant Stale Timbit Crew (1) – if companions are enabled, adds a "Mutant Timbit" companion (HP level x 3.33 + 10, scaled attack/defence) that ignores the companion limit; otherwise a 5-round buff with level/3+1 minions hitting for up to level/2+1.
  - Stale Coffee Bath (2) – 1 round, one hit for 1.5x to 3x the player's attack.
  - Replace with decaf (3) – 5 rounds, enemy damage x0.5.
  - Attack Beaver (5) – 5 rounds, enemy attack and defence x0.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in CanadiaNinja | 0 |
| uses | Uses of CanadiaNinja allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs/companion, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `CN`, colour `` `4 ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Install inspects `accounts` columns (see Notes) and sets every account with specialty `'1'` to `CN`. Uninstall clears `CN`.

## Notes
- The install migration is a broken copy of the Dark Arts one: if an `accounts.canadianinja` column exists it drops `darkarts`; if a `darkartuses` column exists it copies it into `specialtydarkarts` prefs and drops the nonexistent `canadianinjauses`. On a normal 1.1.x install neither column exists, so only the `specialty='1'` to `CN` conversion runs, which reassigns any players still holding old code `1`.
- Attack Beaver makes the enemy harmless for 5 rounds, which is strong for a 5-point skill.
- `apply_companion` requires LotGD 1.1.x companions.
