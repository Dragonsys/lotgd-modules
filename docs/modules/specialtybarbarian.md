# Specialty - Barbarian

`classic-lotgd/specialtybarbarian.php` · **Category:** Specialties · **Version:** 1.11 · **Author:** Enderandrew
**Requires:** None (optional tie-in with lonnycastle)
**Source:** Specialties__specialtybarbarian.zip from dragonprime-reborn.ca

## Summary
A D&D-style Barbarian specialty (code `BB`) with fairly modest combat buffs, offset by +1 max hit point every time the player beats a master. Also adds a book to Lonny's Castle library.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code BB); core accepts only DA/MP/TS from the bundled modules. Details: (S): code BB is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty and at least `mindk` dragon kills. Choosing it adds `cost` (default 5) to `donationspent`.
- **Fight skills** (cost in use points, all 5 rounds):
  - Uncanny Dodge (1) – defence x1.4.
  - Rage (2) – attack x1.5.
  - Damage Reduction (3) – damage shield 1 (reflects damage back at the enemy).
  - Mighty Rage (5) – attack x1.5 plus damage shield 1.
  Too few points gives a 1-round failure buff.
- **Training victory:** each master defeated gives a Barbarian +1 max hit point.
- **Skill growth:** every 3 skill levels gives an extra use. New day: uses = skill/3, +1 if this is the specialty (always +1 regardless of `specialtybonus`).
- **Dragon kill:** skill and uses reset.
- **Castle library (lonnycastle):** "Hello Kitty book (3 Turns)" – costs 3 turns, gives +1 skill and +1 use.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 5 |
| cost | How many points do you need before the specialty is available? | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Barbarian Powers | 0 |
| uses | Uses of Barbarian Powers allowed | 0 |

## Hooks
- `apply-specialties` – applies buffs, deducts uses.
- `castlelib` – handles reading the book (`op69=barbarian`).
- `castlelibbook` – lists the book in the library.
- `choose-specialty` – offers the specialty.
- `dragonkill` – resets skill and uses.
- `fightnav-specialties` – skill links.
- `incrementspecialty` – skill gain.
- `newday` – recalculates uses.
- `pointsdesc` – lodge points description.
- `set-specialty` – intro text, charges `cost`.
- `specialtycolor`, `specialtymodules`, `specialtynames` – registers code `BB`, colour `` `6 ``.
- `training-victory` – +1 max HP.

## Database & files
No tables. `modules/specialtybarbarian/readme.txt` – original readme (copy file, activate; needs LotGD 1.0.3+).

## Notes
- `choose-specialty` does not check donation points, but `set-specialty` always adds `cost` to `donationspent`, so a player without points ends up with negative available points.
- `pointsdesc` outputs `$format`/`$str` even when `cost` is 0, when they are undefined.
- `"damageshield"=>1,4` is a typo: damage shield is 1 and a stray array element `4` is added.
- The library book has no specialty check and subtracts 3 turns without checking the player has them.
