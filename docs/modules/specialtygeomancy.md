# Specialty - Geomancy

`classic-lotgd/specialtygeomancy.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** John M, Eric Stevens
**Requires:** None
**Source:** Specialties__specialtygeomancy.zip from dragonprime-reborn.ca

## Summary
An earth-magic specialty (code `GE`) based on the core Mystical Powers module. Available to everyone, no settings. Its Earthquake skill posts a news line every time it is used.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, and I am not planning a conversion. Resurrection takes only the three bundled specialties (`DA`, `MP`, `TS`), and the code `GE` belongs to none of them. Players are never offered it (`specialty_onboarding.php:14,98,111`), combat refuses its abilities (`specialty_combat.php:21-24`), and a character holding it fails at new day (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to any player without a specialty.
- **Fight skills** (cost in use points, all 5 rounds):
  - Earthquake (1) – attack and defence x1.75; also adds a news item "Strong tremors were felt in the city of <location> today."
  - Stone Shield (2) – defence x2.4, attack x0.8.
  - Fissure (3) – enemy attack x0 (the enemy cannot hurt the player).
  - Boulder Attack (5) – level/3 boulders hitting for 0 to level x 3.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Geomancy | 0 |
| uses | Uses of Geomancy allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses, Earthquake news.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `GE`, colour `` `2 ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Install checks for an `accounts.geo` column but then migrates/drops `geomancy` (mismatched names; on a normal install neither exists), migrates `geomancyuses` if present, and sets every account with specialty `'2'` to `GE`. Uninstall clears `GE`.

## Notes
- Install converts all players with old specialty code `'2'` to Geomancy.
- Earthquake news is added on every use, which can flood the news page.
- Fissure makes the enemy harmless for 5 rounds for 3 points.
- `effectnodmg` is not a real buff key (should be `effectnodmgmsg`).
