# Specialty - Bard

`classic-lotgd/specialtybard.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Enderandrew, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A charm-based Bard specialty (code `BA`) whose buff duration and daily uses grow with the player's charm. Free to choose within a high dragon-kill range (75–94 by default); outside it, it can be bought in the Hunter's Lodge for a limited number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code BA); core accepts only DA/MP/TS from the bundled modules. Details: (S): code BA is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen if the player has between `mindk` and `maxdk`-1 dragon kills, or has bought it. Choosing it there also adds `cost` to `donationspent` (see Notes).
- **Lodge purchase:** outside the DK range the Lodge shows "Study Bard Song (`cost` points)". J. C. Petersen checks points and that it is not already bought; the potion sets the specialty immediately, spends `cost` points and sets `bought`. After `dklast` dragon kills `bought` is cleared.
- **Fight skills:** all last 4 + charm/20 rounds (max 9).
  - Fascinate (1) – enemy attack x0.5.
  - Countersong (2) – damage shield 0.5.
  - Inspire Greatness (3) – attack and defence x1.5.
  - Mass Suggestion (5) – level/3 minions, each hitting for 1 to level x 2.
  Too few points gives a 1-round failure buff.
- **New day (Bards only):** if charm > 0, uses = skill/3 + charm/10 + 1. With charm 0 or less the player gets a "no charm" message and uses are not recalculated.
- **Skill growth:** every 3 skill levels gives an extra use.
- **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many dks do you need before the specialty is available? | 75 |
| maxdk | Maximum dks for which this specialty is available? | 95 |
| cost | Cost of Specialty in Lodge Points | 125 |
| dklast | After purchase in the lodge this specialty wears off after this many dks | 14 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Bard Songs | 0 |
| uses | Uses of Bard Songs allowed | 0 |
| bought | Has this Specialty been bought | 0 |
| dksince | How many dks since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty` – offers the specialty (in range or bought).
- `set-specialty` – intro text; charges `cost`.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – charm-based use calculation.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – registers code `BA`, colour `` `5 ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – lodge description (broken, see Notes).
- `lodge` – purchase link.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `BA`.

## Notes
- `set-specialty` charges `cost` (default 125) whenever the specialty is chosen on the new-day screen, including the supposedly free in-range choice and the free re-pick by a buyer after a DK; there is no points check, so available points can go negative.
- `pointsdesc` uses `$args` while the hook argument is named `$afis`, so nothing is added to the lodge description and `output()` gets an undefined format.
- The charm bonus message always says "1 extra use" though charm/10 uses are added; the `specialtybonus` setting is shown but a flat +1 is applied.
- With charm 0 or less, yesterday's leftover uses are kept instead of being reset.
- `lodge` condition lacks parentheses (link shows at or above `maxdk` even after buying; the run page refuses via `bought`). `op=yes` relies on nav flow rather than re-checking points.
