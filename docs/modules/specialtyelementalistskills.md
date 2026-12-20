# Specialty - Elementalist Skills

`classic-lotgd/specialtyelementalistskills.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Billie Kennedy, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
An elemental-summoning specialty (code `EL`). Free to choose within a dragon-kill range (38–57 by default). It is meant to be buyable in the Hunter's Lodge outside that range, but the Lodge link points at a misspelled module name and does not work.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code EL); core accepts only DA/MP/TS from the bundled modules. Details: (S): code EL is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen if the player has between `mindk` and `maxdk`-1 dragon kills, or has bought it.
- **Lodge purchase (broken):** the Lodge shows "Study Elementalist Skills (`cost` points)", but it links to `module=specialtyselementalist`, which does not exist. The run code itself (J. C. Petersen, points check, potion sets specialty, spends `cost`, sets `bought`, expires after `dklast` DKs) matches the other DaveS specialties.
- **Fight skills** (cost in use points, all 5 rounds):
  - Air Elemental (1) – enemy attack x0.7.
  - Water Elemental (2) – attack x2.
  - Earth Elemental (3) – level/2.5+1 stone golems hitting for up to level/1.8+1.
  - Fire Elemental (5) – one minion hitting for 1.75x to 3.5x the player's attack each round.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many dks do you need before the specialty is available? | 38 |
| maxdk | Maximum dks for which this specialty is available? | 58 |
| cost | Cost of Specialty in Lodge Points | 100 |
| dklast | After purchase in the lodge this specialty wears off after this many dks | 12 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Elementalist Skills | 0 |
| uses | Uses of Elementalist Skills allowed | 0 |
| bought | Has Elementalist Specialty been bought (label says Arcane Runes) | 0 |
| dksince | How many dks since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty` – offers the specialty (in range or bought).
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – registers code `EL`, colour `` `^ ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – lodge description (only outside the DK range).
- `lodge` – purchase link (wrong module name).

## Database & files
No tables. Uninstall clears `specialty` for accounts with `EL`.

## Notes
- Lodge link uses `module=specialtyselementalist`; fix it to `specialtyelementalistskills` to make the purchase work.
- The purchase text says "Arcane Runes" (copy/paste).
- `lodge` condition lacks parentheses; `op=yes` relies on nav flow rather than re-checking points.
