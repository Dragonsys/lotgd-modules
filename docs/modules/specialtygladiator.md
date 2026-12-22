# Specialty - Gladiator

`classic-lotgd/specialtygladiator.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Rolland - based on Mystic Powers by Eric Stevens
**Requires:** None
**Source:** Specialties__Specialty - Gladiator.zip from dragonprime-reborn.ca

## Summary
An arena-fighter specialty (code `GL`) based on the core Mystical Powers module. Available to everyone, no settings.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**; a conversion is not planned. It would add a specialty with the code `GL`, and the core accepts only `DA`, `MP` and `TS` from the bundled modules. It is never offered (`specialty_onboarding.php:14,98,111`), its abilities are refused (`specialty_combat.php:21-24`), and a player who held it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to any player without a specialty.
- **Fight skills** (cost in use points):
  - Gladiator Agility (1) – 10 rounds, defence x1.6, enemy attack x0.9.
  - Courageous Rampage (2) – 10 rounds, one minion hitting for 1 to level x 3.
  - Superhuman Strength (3) – 5 rounds, enemy defence set by `e_rand(0.1,0.2,0.3)`, which rounds to 0 (enemy has no defence).
  - Godly Weapon (5) – 5 rounds, damage shield 2 (reflects double the damage taken).
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Gladiator | 0 |
| uses | Uses of Gladiator allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `GL`, colour `` `7 ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Install migrates old `accounts.gladiator`/`gladiatoruses` columns if present and sets every account with specialty `'2'` to `GL`. Uninstall clears `GL`.

## Notes
- Install converts all players with old specialty code `'2'` to Gladiator.
- Skills 2, 3 and 5 use an undefined `$ccode2` in their nav labels (no colour, PHP notice).
- `effectnodmg` is not a real buff key.
