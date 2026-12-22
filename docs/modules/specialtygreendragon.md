# Specialty - Green Dragon Magics

`classic-lotgd/specialtygreendragon.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Adam Churchill
**Requires:** None (intended for the Green Dragon race)
**Source:** Races__racegreendragon.zip from dragonprime-reborn.ca

## Summary
A fire-breathing specialty (code `GD`) meant to accompany the Green Dragon race, based on the Chicken Mage specialty. Its buffs are modest. Nothing restricts it to the race.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The core accepts only the bundled Dark Arts, Mystical Powers and Thieving Skills (`DA`, `MP`, `TS`), and this module would add `GD` as a fourth. Nobody is ever offered it (`specialty_onboarding.php:14,98,111`), combat refuses its abilities (`specialty_combat.php:21-24`), and a player who held it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen (as "Green Dragon Magician") to players with no specialty and at least `mindks` dragon kills.
- **Fight skills** (cost in use points, all 5 rounds):
  - Fira (1) – ceil(level/3) fire bursts hitting for up to 2.
  - Fire Wheel (2) – ceil(level/4) flames hitting for 1 to ceil(level/4).
  - Fireball (3) – ceil(level/7) fireballs hitting for 3 to level/2, enemy attack x0.8.
  - Volcanic Eruption (5) – one hit per round for level/2 to level.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindks | Minimum DKs required before available | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Green Dragon Magics | 0 |
| uses | Uses of Green Dragon Magics allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `GD`, colour `` `4 ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `GD`.

## Notes
- No race check; the author's comment says it should only be used for the Green Dragon race.
- The settings title row has a space before `title` (`"..., title"`), so it may show as a plain setting instead of a header.
