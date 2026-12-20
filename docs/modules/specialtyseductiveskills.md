# Specialty - Seductive Skills

`classic-lotgd/specialtyseductiveskills.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Lonny Luberts, based on work by Sixf00t4, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A charm/seduction specialty (code `SE`). Free within a dragon-kill range (22–41 by default); outside it, it can be bought in the Hunter's Lodge for a limited number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code SE); core accepts only DA/MP/TS from the bundled modules. Details: (S): code SE is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered at new day if the player has `mindk` to `maxdk`-1 dragon kills, or has bought it.
- **Lodge purchase:** outside the range the Lodge shows "Study Seductive Skills (`cost` points)"; accepting sets the specialty, spends `cost` points and sets `bought`, which expires after `dklast` dragon kills.
- **Fight skills:**
  - Sirens (1) – regenerate level HP per round, 3 rounds.
  - Dancing (2) – 5 rounds; damage values without a minion count.
  - Spellbound (3) – enemy attack x0, 5 rounds.
  - Sleep (5) – enemy attack x0, 6 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + 1.
- **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 22 |
| maxdk | Maximum DKs for which this specialty is available | 42 |
| cost | Cost of Specialty in Lodge Points | 75 |
| dklast | After purchase this specialty wears off after this many DKs | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Seductive Skills | 0 |
| uses | Uses of Seductive Skills allowed | 0 |
| bought | Has Seductive Skills Specialty been bought | 0 |
| dksince | DKs since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor` – code `SE`, colour `` `^ ``.
- `specialtymodules` – maps `SE` to the wrong module (see Notes).
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – Lodge description (outside the range only).
- `lodge` – purchase link.

## Database & files
No tables. Uninstall clears `SE`.

## Notes
- `specialtymodules` returns `specialtyarcanerunes` for code `SE` (copy-paste error).
- Dancing likely deals no damage because it sets no `minioncount`.
- `lodge` condition lacks parentheses; `op=yes` relies on the nav flow rather than re-checking points.
