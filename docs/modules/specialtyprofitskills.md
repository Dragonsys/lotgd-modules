# Specialty - Profit Skills

`classic-lotgd/specialtyprofitskills.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Daniel Cannon
**Requires:** None
**Source:** Specialties__specialtyprofitskills.zip from dragonprime-reborn.ca

## Summary
A gold-and-greed themed specialty (code `PS`) built as a reskin of the core Dark Arts module. Available to everyone, but its code clashes with Psionic Skills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, and I am not planning a conversion. Only `DA`, `MP` and `TS` from the bundled modules are accepted as specialties, which rules out the code `PS`. Players are never offered it (`specialty_onboarding.php:14,98,111`), the fight code refuses its abilities (`specialty_combat.php:21-24`), and anyone who did end up with it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** always offered at new day.
- **Fight skills** (nav labels still read Skeleton Crew / Voodoo / Curse Spirit / Wither Soul):
  - 1 – "Spirits profit": level/3+1 minions, up to level/2+1 damage each, 5 rounds.
  - 2 – a single hit for attack x1.5 to x3 (no round count set).
  - 3 – "Curse Spirit": enemy damage x0.5, 5 rounds.
  - 5 – "Wither Profit": enemy attack and defence x0, 5 rounds.
- **Skill growth/new day:** standard – extra use every 3 skill levels; uses = skill/3 + `specialtybonus`.
- **Dragon kill:** skill reset to 0, uses set to 3.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Profit Skills | 0 |
| uses | Uses of Profit Skills allowed | 3 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `PS`, colour `` `$ ``.
- `dragonkill` – resets skill.

## Database & files
No tables. Install migrates old `accounts.profitskills`/`profitskillsuses` columns into prefs and converts every account with specialty `1` to `PS`. Uninstall clears `PS`.

## Notes
- **Code clash:** Psionic Skills (`specialtypsionicskills`) also uses `PS`; do not enable both. Uninstalling either clears the other's players too.
- Install rewrites specialty `1` (the old core Dark Arts code) to Profit Skills, which would move legacy Dark Arts players over.
- Skill 3 uses translation schema `module-specialtydarkarts` (copy leftover).
