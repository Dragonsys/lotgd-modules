# Specialty - Magician

`classic-lotgd/specialtymagician.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Crazed Lady, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A stage-magician specialty (code `MA`) with rabbit-themed skills. Free to choose within a dragon-kill range (18–37 by default). The Lodge link and the uninstall routine were copied from other modules without being changed, so buying it in the Lodge does not work and uninstalling it damages another specialty.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Resurrection offers and runs only the three bundled specialty modules, and this one would be a fourth. Because it reuses the code `MP`, the new-day check lets it through (`newday_daily.php:96-97`). `specialty_onboarding.php:14` still maps `MP` only to `specialtymysticpower`, so nobody ever picks this module, and it is never used in combat (`specialty_combat.php:21-24`).

## What it does
- **Choosing:** offered on the new-day specialty screen if the player has between `mindk` and `maxdk`-1 dragon kills, or has bought it.
- **Lodge purchase (broken):** outside the DK range the Lodge shows "Study Arcane Runes (`cost` points)" linking to `module=specialtyarcanerunes`, i.e. it sells Arcane Runes, not Magician. This module's own run page (J. C. Petersen, points check, sets specialty `MA`, spends `cost`, sets `bought`) is never linked.
- **Fight skills** (cost in use points):
  - Quick Heal (1) – 4 rounds, regenerate HP equal to level each round.
  - Cheap Trick (2) – 5 rounds, one minion hitting for 1 to level x 3.
  - Rabbit Pummel (3) – 6 rounds, 3 rabbit minions, but no damage range is set, so they do nothing.
  - Pet Thumper (5) – 7 rounds, damage shield 2.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many dks do you need before the specialty is available? | 18 |
| maxdk | Maximum dks for which this specialty is available? | 38 |
| cost | Cost of Specialty in Lodge Points | 50 |
| dklast | After purchase in the lodge this specialty wears off after this many dks | 8 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Magician | 0 |
| uses | Uses of Magician allowed | 0 |
| bought | Has Magician Specialty been bought | 0 |
| dksince | How many dks since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty` – offers the specialty (in range or bought).
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – registers code `MA`, colour `` `# ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – lodge description (only outside the DK range).
- `lodge` – purchase link (points to Arcane Runes).

## Database & files
No tables.

## Notes
- **Uninstall bug:** it resets players with specialty `MP` (core Mystical Powers) instead of `MA`, wiping Mystical Powers players and leaving Magicians with a dead code.
- The Lodge link sells Arcane Runes; with specialtyarcanerunes also active, the Lodge shows two "Study Arcane Runes" links. Change the label and URL to `specialtymagician` to fix.
- Fight nav labels use an undefined `$ccode2` (no colour, PHP notice).
- The `lodge` condition lacks parentheses, and `op=yes` takes the points check on trust instead of repeating it.
