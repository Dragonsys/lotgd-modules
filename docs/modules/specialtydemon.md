# Specialty - Unholy Powers

`classic-lotgd/specialtydemon.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Christian Rutsch, Text: Feliks Templin
**Requires:** None
**Source:** Specialties__specialtydemon0.zip from dragonprime-reborn.ca

## Summary
A dark-magic specialty (code `UP`) whose powers come from the death overlord (Ramius). Available from 15 dragon kills. Its top skill costs 11 uses and kills almost any enemy outright while giving a gem.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code UP); core accepts only DA/MP/TS from the bundled modules. Details: (S): code UP is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty and at least `mindk` dragon kills.
- **Fight skills** (cost in "sacrifices", i.e. use points):
  - Ghostly Whispers (1) – 5 rounds, enemy attack x0.7 and enemy damage x0.85.
  - Icy Grip (2) – 1 round, one hit for about level x 6–8.
  - Horned (3) – 5 rounds, defence x1.20–1.25 and one minion hitting for about level x 3–5.
  - Lord of the Underworld (5) – 5 rounds, attack and defence each x2.0–2.6 (random).
  - Unholy Offering (11) – 1 round, invulnerable, one hit for 1493–1513 damage (capped at the enemy's HP), and +1 gem.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.
- The specialty name is hidden from `specialtynames` when called from the inn.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Dragonkills required to choose this | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Demon | 0 |
| uses | Uses of Demon allowed | 0 |

## Hooks
Registered in `modules/specialtydemon/install.php`:
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses, Unholy Offering gem.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `UP`, colour `` `5 ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Helper files: `modules/specialtydemon/dohook.php` (all hook logic), `install.php` (hook registration), `uninstall.php` (clears `UP` specialties).

## Notes
- The helper files open with the short tag `<?`. On servers with `short_open_tag` off (the PHP default in many builds), their code is printed as text instead of run, so no hooks get installed and the specialty does nothing.
- `specialtydemon_uninstall()` never includes `uninstall.php`, so players keep the `UP` code after uninstall.
- Icy Grip and Horned have `minbadguydamage` larger than `maxbadguydamage`.
- Unholy Offering is effectively a guaranteed kill plus a gem per use, which is very strong if a player can stack 11 uses.
