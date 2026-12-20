# Specialty - Swordsman

`classic-lotgd/specialtyswordsman.php` · **Category:** Specialties · **Version:** 1.40 · **Author:** Tizen
**Requires:** None
**Source:** Specialties__specialtyswordsman.zip from dragonprime-reborn.ca

## Summary
A plain fighter specialty (code `SW`) with four melee skills, available to everyone.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code SW); core accepts only DA/MP/TS from the bundled modules. Details: (S): code SW is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** always offered at new day.
- **Fight skills:**
  - Bash (1) – attack and defence x3 for 1 round.
  - Increased HP Recovery (2) – regenerate level HP per round, 6 rounds.
  - Provoke (3) – enemy attack x1.2 and defence x0.4, 10 rounds.
  - Berserk (5) – attack x1.6, defence x0.8, 10 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + `specialtybonus`.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Minimum DK for specialty | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Swordsman | 0 |
| uses | Uses of Swordsman allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `SW`, colour `` `^ ``.
- `dragonkill` – resets skill/uses.

## Database & files
No tables. Uninstall clears `SW`.

## Notes
- The `mindk` setting is never read; the specialty is available at 0 DKs.
- Berserk uses a misspelled translation schema (`module-speciatlyswordsman`).
