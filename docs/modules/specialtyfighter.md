# Specialty - Fighter

`classic-lotgd/specialtyfighter.php` · **Category:** Specialties · **Version:** 1.11 · **Author:** Enderandrew
**Requires:** None (optional tie-in with lonnycastle)
**Source:** Specialties__specialtyfighter.zip from dragonprime-reborn.ca

## Summary
A D&D-style Fighter specialty (code `FI`) with straightforward attack/defence feats and a Lonny's Castle library book. Part of the same series as specialtybarbarian.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code FI); core accepts only DA/MP/TS from the bundled modules. Details: (S): code FI is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty and at least `mindk` dragon kills. Choosing it adds `cost` (default 5) to `donationspent` without checking points.
- **Fight skills** (cost in use points):
  - Cleave (1) – 5 rounds, attack x1.5.
  - Combat Reflexes (2) – 5 rounds, defence x1.6.
  - Improved Sunder (3) – 5 rounds, enemy attack and defence x0.5.
  - Whirlwind Attack (5) – 3 rounds, attack x3.5.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1 regardless of `specialtybonus`).
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.
- **Castle library:** "Book of Five Rings (3 Turns)" – costs 3 turns, gives +1 skill and +1 use.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 5 |
| cost | How many points do you need before the specialty is available? | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Fighter Feats | 0 |
| uses | Uses of Fighter Feats allowed | 0 |

## Hooks
- `apply-specialties` – applies buffs, deducts uses.
- `castlelib` / `castlelibbook` – library book (`op69=fighter`).
- `choose-specialty` – offers the specialty.
- `dragonkill` – resets skill and uses.
- `fightnav-specialties` – skill links.
- `incrementspecialty` – skill gain.
- `newday` – recalculates uses.
- `pointsdesc` – lodge points description.
- `set-specialty` – intro text, charges `cost`.
- `specialtycolor`, `specialtymodules`, `specialtynames` – registers code `FI`, colour `` `2 ``.

## Database & files
No tables. `modules/specialtyfighter/readme.txt` – original readme (copy file, activate). Uninstall clears `FI`.

## Notes
- `set-specialty` charges `cost` with no points check, so available points can go negative.
- `pointsdesc` outputs undefined `$format`/`$str` when `cost` is 0.
- The library book has no specialty check and subtracts 3 turns without checking the player has them.
