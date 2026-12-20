# Specialty - Arcane Runes

`classic-lotgd/specialtyarcanerunes.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Chris Vorndran, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A rune-magic specialty (code `AR`) with four combat skills. Free to choose within a dragon-kill range (26–45 by default); outside that range it can be bought in the Hunter's Lodge for donation points and lasts a set number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code AR); core accepts only DA/MP/TS from the bundled modules. Details: (S): code AR is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen if the player has between `mindk` and `maxdk`-1 dragon kills, or has bought it.
- **Lodge purchase:** outside the DK range the Lodge shows "Study Arcane Runes (`cost` points)". J. C. Petersen checks points and that it is not already bought; drinking the potion sets the specialty to Arcane Runes immediately, spends `cost` points and sets `bought`. After `dklast` dragon kills `bought` is cleared.
- **Fight skills** (cost in use points, all 5 rounds):
  - Odin's Illusion Rune (1) – one minion hitting for level/3 to level/2+10 damage.
  - Binding Rune (2) – enemy attack and defence x0.3.
  - Ottastafur Rune (3) – attack and defence x1.75.
  - End of Strife Rune (5) – lifetap 1.75 (heals 175% of damage dealt).
  Too few points gives a 1-round failure buff.
- **Skill growth/new day:** standard – every 3 skill levels gives an extra use; uses per day = skill/3 + `specialtybonus` if this is the specialty.
- **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many dks do you need before the specialty is available? | 26 |
| maxdk | Maximum dks for which this specialty is available? | 46 |
| cost | Cost of Specialty in Lodge Points | 75 |
| dklast | After purchase in the lodge this specialty wears off after this many dks | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Arcane Runes | 0 |
| uses | Uses of Arcane Runes allowed | 0 |
| bought | Has Arcane Runes Specialty been bought | 0 |
| dksince | How many dks since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty` – offers the specialty (in range or bought).
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – registers code `AR`, colour `` `6 ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – lodge description (only outside the DK range).
- `lodge` – purchase link.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `AR` or `AS`.

## Notes
- Uninstall also wipes the code `AS`, which belongs to other specialty modules (e.g. Arcanist Skills) – players with that specialty lose it too.
- The `lodge` condition lacks parentheses, so players at or above `maxdk` see the link even after buying; the run page still refuses via the `bought` check.
- `op=yes` does not re-check points; relies on the nav flow from `op=start`.
