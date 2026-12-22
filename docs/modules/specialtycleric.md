# Specialty - Cleric

`classic-lotgd/specialtycleric.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Enderandrew, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A healing-focused D&D Cleric specialty (code `CL`). Free to choose within a dragon-kill range (12–31 by default); outside it, it can be bought in the Hunter's Lodge for a limited number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Specialty `CL` would be a fourth choice, and the core allows only `DA`, `MP` and `TS` from the bundled modules. The specialty choice never lists it (`specialty_onboarding.php:14,98,111`); a player who somehow had it would find combat refusing its abilities (`specialty_combat.php:21-24`) and the new-day check failing (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen if the player has between `mindk` and `maxdk`-1 dragon kills, or has bought it.
- **Lodge purchase:** outside the DK range the Lodge shows "Study Cleric (`cost` points)". J. C. Petersen checks points and that it is not already bought; the potion sets the specialty immediately, spends `cost` points and sets `bought`. After `dklast` dragon kills `bought` is cleared.
- **Fight skills** (cost in use points, all 5 rounds):
  - Cure Light Wounds (1) – regenerate HP equal to level each round.
  - Hold Person (2) – enemy attack x0.4.
  - Searing Light (3) – attack x2.5.
  - Regenerate (5) – regenerate level x 3.5 HP per round.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1 regardless of `specialtybonus`).
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 12 |
| maxdk | Maximum dks for which this specialty is available? | 32 |
| cost | Cost of Specialty in Lodge Points | 50 |
| dklast | After purchase in the lodge this specialty wears off after this many dks | 8 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Cleric Spells | 0 |
| uses | Uses of Cleric Spells allowed | 0 |
| bought | Has Cleric Specialty been bought | 0 |
| dksince | How many dks since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty` – offers the specialty (in range or bought).
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – registers code `CL`, colour `` `1 ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – lodge description (only outside the DK range).
- `lodge` – purchase link.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `CL`.

## Notes
- `lodge` condition lacks parentheses, so players at or above `maxdk` see the link even after buying; the run page still refuses via the `bought` check.
- `op=yes` takes it that `op=start` already checked the points and does not check them again.
