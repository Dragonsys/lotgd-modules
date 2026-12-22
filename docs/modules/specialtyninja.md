# Specialty - Ninja

`classic-lotgd/specialtyninja.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Harry B and Kenny Chu
**Requires:** None
**Source:** Specialties__specialtyninja.zip from dragonprime-reborn.ca

## Summary
A basic stealth/assassin specialty (code `NI`) with four combat skills, available to everyone with no restrictions.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The core accepts only the bundled Dark Arts, Mystical Powers and Thieving Skills (`DA`, `MP`, `TS`), and this module would add `NI` as a fourth. Nobody is ever offered it (`specialty_onboarding.php:14,98,111`), combat refuses its abilities (`specialty_combat.php:21-24`), and a player who held it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** always offered on the new-day specialty screen.
- **Fight skills** (all 5 rounds):
  - Side Kick (1) – level/3+2 minions, each up to level/2+1 damage.
  - Poison Dart (2) – attack x2.5.
  - Stealth (3) – enemy attack x0 (enemy cannot hurt you).
  - Powder (5) – attack x2.5 and enemy defence x0.
  Too few points gives a 1-round failure message.
- **Skill growth/new day:** standard – every 3 skill levels gives an extra use; uses per day = skill/3 + `specialtybonus` for Ninjas.
- **Dragon kill:** skill and uses reset.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Ninja | 0 |
| uses | Uses of Ninja allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `NI`, colour `` `3 ``.
- `dragonkill` – resets skill/uses.

## Database & files
No tables. Install migrates old `accounts.ninja`/`ninjauses` columns into prefs and drops them, and converts any account with specialty `4` to `NI`. Uninstall clears `NI`.

## Notes
- The install migration rewrites specialty `4` to Ninja; if another module or an old core install used `4`, those players become Ninjas.
- Stealth and Powder are very strong for their cost (full immunity for 5 rounds at 3 points).
