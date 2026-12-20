# Specialty - Chronomancy

`classic-lotgd/specialtychronomancer.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** John M, Enderandrew
**Requires:** None (optional tie-in with lonnycastle)
**Source:** Specialties__specialtychronomancer.zip from dragonprime-reborn.ca

## Summary
A time-magic specialty (code `CH`) based on Enderandrew's Druid module, with four combat skills and a Lonny's Castle library book. Several internal references use the wrong module name, so the library book and cross-module lookups do not work.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code CH); core accepts only DA/MP/TS from the bundled modules. Details: (S): code CH is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty and at least `mindk` dragon kills. Choosing it adds `cost` (default 5) to `donationspent` without checking the player has the points.
- **Fight skills** (cost in use points):
  - Slow Time (1) – 5 rounds, attack x1.95.
  - Rapid Aging (2) – 5 rounds, enemy attack and defence x0.5.
  - Turn Back Time (3) – 5 rounds, regenerate level x 3 HP per round.
  - Freeze Time (5) – 1 round, attack and defence x5, enemy attack x0.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1 regardless of `specialtybonus`).
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.
- **Castle library:** "Time After Time (3 Turns)" – costs 3 turns; meant to give +1 skill and use (see Notes).

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 5 |
| cost | How many points do you need before the specialty is available? | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Chronomancy | 0 |
| uses | Uses of Chronomancy allowed | 0 |

## Hooks
- `apply-specialties` – applies buffs, deducts uses.
- `castlelib` / `castlelibbook` – library book (`op69=chrono`).
- `choose-specialty` – offers the specialty.
- `creatureencounter`, `village` – registered but not handled.
- `dragonkill` – resets skill and uses.
- `fightnav-specialties` – skill links.
- `incrementspecialty` – skill gain.
- `newday` – recalculates uses.
- `pointsdesc` – lodge points description.
- `set-specialty` – intro text, charges `cost`.
- `specialtycolor`, `specialtymodules`, `specialtynames` – registers code `CH`, colour `` `6 ``.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `CH`.

## Notes
- Uses code `CH`, the same as specialtycharms; do not enable both.
- The library book and `specialtymodules` use module name `specialtychrono` instead of `specialtychronomancer`, so reading the book costs 3 turns but writes skill/uses to prefs of a nonexistent module, and other modules cannot locate this specialty's prefs.
- `pointsdesc` outputs undefined `$format`/`$str` when `cost` is 0.
- The library book subtracts 3 turns without checking the player has them.
