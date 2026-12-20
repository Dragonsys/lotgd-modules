# Specialty - Jedi

`classic-lotgd/specialtyjedi.php` · **Category:** Specialties · **Version:** 1.00 · **Author:** Pulni4kiya
**Requires:** None
**Source:** Specialties__specialtyjedi.zip from dragonprime-reborn.ca

## Summary
A Star Wars "light side of the Force" specialty (code `FJ`) whose skills scale with the player's level. Optionally lets skill points carry over across dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code FJ); core accepts only DA/MP/TS from the bundled modules. Details: (S): code FJ is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty, at least `mindk` dragon kills and `cost` unspent points.
- **Fight skills** (cost in use points):
  - Force Mind Trick (1) – level/3+5 rounds, enemy attack x(0.95 - level x 0.02).
  - Force Heal (2) – level/3+5 rounds, regenerate HP equal to level each round.
  - Force Protect (4) – rounds = level, damage shield 0.3 + level x 0.03.
  - Force Absorb (5) – rounds = level, defence x(1 + level x 0.2), enemy attack x(0.95 - level x 0.03).
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1 regardless of `specialtybonus`).
- **Skill growth:** every 3 skill levels gives an extra use.
- **Dragon kill:** uses reset; skill resets to 0, or if `stdk` is on, skill is kept and increased by 1.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 0 |
| cost | How many points do you need before the specialty is available? | 0 |
| stdk | Do the skills stay after DK? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in the Force | 0 |
| uses | Uses of the Force allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – registers code `FJ`, colour `` `# ``.
- `dragonkill` – resets or carries over skill.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `FJ`.

## Notes
- With `stdk` on, the DK bonus +1 skill is given to every player on each DK, not only Jedi.
- `set-specialty` uses an undefined `$cost` (always 0), so the `cost` setting is checked but never charged.
