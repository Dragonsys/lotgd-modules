# Specialty - Combat Tactics

`classic-lotgd/specialtycombattactics.php` · **Category:** Specialties · **Version:** 0.2a · **Author:** CJ Vaughn based on Dark Arts specialty by Eric Stevens
**Requires:** None
**Source:** Specialties__specialtycombattactics.zip from dragonprime-reborn.ca

## Summary
A modern-military specialty (code `CT`) built on the core Dark Arts template: backup troops, a knife ambush, disarm and a flashbang. Available to everyone, no settings.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code CT); core accepts only DA/MP/TS from the bundled modules. Details: (S): code CT is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to any player without a specialty.
- **Fight skills** (cost in use points):
  - Call For Backup (1) – 5 rounds, level/3+1 minions hitting for up to level/2+1.
  - Ambush (2) – 1 round, one hit for 1.5x to 3x the player's attack.
  - Disarm (3) – 5 rounds, enemy damage x0.5.
  - Flashbang Grenade (5) – 5 rounds, enemy attack and defence x0 (enemy cannot hurt the player).
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Combat Arts | 0 |
| uses | Uses of Combat Arts allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `CT`, colour `` `$ ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `CT`.

## Notes
- The Flashbang Grenade nav label shows cost "(1)" although it costs 5 points.
- The one-use new-day message has a mismatched argument list, so the bonus number is missing and the specialty name is printed oddly.
- Flashbang makes the enemy harmless for 5 rounds, which is strong.
