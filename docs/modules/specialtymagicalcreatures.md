# Specialty - Care of Magical Creatures

`classic-lotgd/specialtymagicalcreatures.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** JollyGG
**Requires:** None
**Source:** harry-potter-specialty-pack-2-JollyGG.zip from dragonprime-reborn.ca

## Summary
A Harry Potter themed specialty (code `MC`) that summons magical creatures in combat. Modest buffs, same numbers as specialtygreendragon. Its uninstall uses the wrong code.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code CM); core accepts only DA/MP/TS from the bundled modules. Details: (S): code CM is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen (as "Care of Magical Creatues", sic) to players with no specialty and at least `mindks` dragon kills.
- **Fight skills** (cost in use points, all 5 rounds):
  - Nifflers (1) – ceil(level/3) nifflers hitting for up to 2.
  - Bowtruckles (2) – ceil(level/4) bowtruckles hitting for 1 to ceil(level/4).
  - Blast-Ended Skrewts (3) – ceil(level/7) skrewts hitting for 3 to level/2, enemy attack x0.8.
  - Hippogriffs (5) – one hippogriff hitting for level/2 to level.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindks | Minimum DKs required before available (label says "VEs") | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Care of Magical Creatures | 0 |
| uses | Uses of Care of Magical Creatures allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `MC`, colour `` `6 ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables.

## Notes
- Uninstall resets specialty `CM` instead of `MC`, so players keep a dead specialty code after uninstall.
- The settings title row has a space before `title`, so it may not render as a header.
