# Specialty - Psychic Powers

`classic-lotgd/specialtypsychic.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Selenity Hyperion, idea by DaveS
**Requires:** None
**Source:** Specialties__specialtypsychic.zip from dragonprime-reborn.ca

## Summary
A psychic specialty (code `PE`) with anticipation, damage, healing and a blast skill. Unlocked by dragon kills and charges donation points when chosen.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code PE); core accepts only DA/MP/TS from the bundled modules. Details: (S): code PE is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered at new day once the player has `mindk` dragon kills. Choosing it adds `cost` to the player's spent donation points.
- **Fight skills:**
  - Anticipation (1) – enemy attack x0.5, 2 rounds.
  - Psy Punch (2) – 2 minions up to level/2+15 damage, 4 rounds.
  - Psychic Powers Healing (3) – regenerate level x1.5 HP per round, 5 rounds.
  - Space Blast (5) – attack and defence x2.5, enemy attack x0, 2 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + 1.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 50 |
| cost | Donation points charged when the specialty is chosen | 500 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Psychic Powers | 0 |
| uses | Uses of Psychic Powers allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer, intro text, point charge.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames` – registers the name only for staff, players with `mindk` DKs, or players with enough points.
- `specialtycolor`, `specialtymodules` – code `PE`, colour `` `5 ``.
- `dragonkill` – resets skill/uses.
- `pointsdesc` – Lodge description.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `PE`.

## Notes
- `choose-specialty` only checks dragon kills, not points, yet `set-specialty` charges `cost`; players without the points end up with `donationspent` above `donation`.
- `pointsdesc` calls `output()` even when `cost` is 0, with undefined `$format`/`$str`.
- Install prints an "Installed/Updated" banner; `op69` is read but unused. Calls `tlschema("fightnav")` without restoring it.
