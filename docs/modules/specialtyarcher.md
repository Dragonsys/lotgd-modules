# Specialty - Archer

`classic-lotgd/specialtyarcher.php` · **Category:** Specialties · **Version:** 1.1 · **Author:** Tizen
**Requires:** None
**Source:** Specialties__specialtyarcher.zip from dragonprime-reborn.ca

## Summary
A bow-themed specialty (code `AR`) with five combat skills costing 1–5 use points. Available to every player; the minimum-DK setting is not enforced.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code AR); core accepts only DA/MP/TS from the bundled modules. Details: (S): code AR is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to any player without a specialty.
- **Fight skills** (cost in use points):
  - Double Strafe (1) – 4 rounds, attack x2.
  - Owl's Eye (2) – rounds equal to the player's level, attack x1.75.
  - Vulture's Eye (3) – 3 rounds, attack x(1 + level x 0.2), i.e. up to x4 at level 15.
  - Improve Concentration (4) – 8 rounds, attack and defence x1.5.
  - Arrow Shower (5) – 1 round, attack and defence x11.
  Too few points gives a 1-round "trip over your own feet" buff.
- **Skill growth/new day:** every 3 skill levels gives an extra use; uses per day = skill/3 + `specialtybonus` if this is the specialty.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Minimum DK for specialty (not used by the code) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Archer | 0 |
| uses | Uses of Archer allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `AR`, colour `` `^ ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `AR`.

## Notes
- Uses the code `AR`, the same as specialtyarcanerunes; do not enable both. Each one's uninstall would also wipe the other's players.
- `mindk` is shown in settings but never checked.
- Arrow Shower uses schema `module-specialtyswordsman` (copy/paste leftover; only affects translation).
