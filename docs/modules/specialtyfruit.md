# Specialty - Fruit Thrower

`classic-lotgd/specialtyfruit.php` · **Category:** Specialties · **Version:** 1.0.0 · **Author:** Simon Welsh, using the specialties guide by Chris Vorndran
**Requires:** None
**Source:** Specialties__specialtyfruit.zip from dragonprime-reborn.ca

## Summary
A joke specialty (code `FT`) where the player throws apples, drops banana peels and eats fruit. Available from 5 dragon kills. Its top skill costs 6 points.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Specialty `FT` would be a fourth choice, and the core allows only `DA`, `MP` and `TS` from the bundled modules. The specialty choice never lists it (`specialty_onboarding.php:14,98,111`); a player who somehow had it would find combat refusing its abilities (`specialty_combat.php:21-24`) and the new-day check failing (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty and at least `mindk` dragon kills.
- **Fight skills** (cost in use points):
  - Throw Apples (1) – 5 rounds, one minion hitting for 1 to (current uses x attack + 1).
  - Drop banana peel (2) – 1 round, enemy attack and defence x0.1.
  - Eat Fruit (3) – 5 rounds, regenerate HP equal to half the player's remaining forest turns.
  - Fruit Cannon (6) – 5 rounds, attack x ceil(level/4) (intended to include charm, see Notes).
  Too few points gives a 1-round "CHEATER!!!" buff that sets the player's attack and defence to 0 for that round.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Minimum DK for specialty | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Fruit Thrower | 0 |
| uses | Uses of Fruit Thrower allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `FT`, colour `` `4 ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `FT`.

## Notes
- Fruit Cannon uses `$sesion` (typo), so charm is ignored and the multiplier is only ceil(level/4).
- Throw Apples damage scales with the number of uses the player holds, so it is much stronger for players with many stored uses.
- Bullet characters in the fight nav are in a single-byte encoding and show broken on UTF-8 servers.
