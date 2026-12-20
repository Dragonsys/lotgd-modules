# Specialty - Rhetoric

`classic-lotgd/specialtyrhetoric.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Sixf00t4, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A comic "power of words" specialty (code `RH`, "Rhetoric Skills"). Free within a dragon-kill range (46–65 by default); outside it, it can be bought in the Hunter's Lodge for a limited number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code RH); core accepts only DA/MP/TS from the bundled modules. Details: (S): code RH is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered at new day if the player has `mindk` to `maxdk`-1 dragon kills, or has bought it.
- **Lodge purchase:** outside the range the Lodge shows "Study Rhetoric (`cost` points)"; accepting sets the specialty, spends `cost` points and sets `bought`, which expires after `dklast` dragon kills.
- **Fight skills:**
  - Dictionaries (1) – 3 minions, 5 rounds (no damage values set, so it does nothing).
  - Big Words (2) – enemy attack x0, 5 rounds.
  - Tongue Twisters (3) – attack x1.5, 5 rounds.
  - Long Speech (5) – regenerate level HP per round, 9 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + 1.
- **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 46 |
| maxdk | Maximum DKs for which this specialty is available | 66 |
| cost | Cost of Specialty in Lodge Points | 100 |
| dklast | After purchase this specialty wears off after this many DKs | 12 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Rhetoric | 0 |
| uses | Uses of Rhetoric left | 0 |
| bought | Has Rhetoric Specialty been bought | 0 |
| dksince | DKs since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `RH`, colour `` `4 ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – Lodge description (outside the range only).
- `lodge` – purchase link.

## Database & files
No tables. Uninstall clears `RH`.

## Notes
- The level-1 skill has no damage settings and has no effect.
- Big Words (2 points) gives full immunity for 5 rounds, which is cheap.
- `lodge` condition lacks parentheses; `op=yes` relies on the nav flow rather than re-checking points.
