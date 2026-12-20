# Specialty - Beast Calling

`classic-lotgd/specialtybeastcall.php` · **Category:** Specialties · **Version:** 5.0 · **Author:** Chris Vorndran, DaveS Modifications
**Requires:** None
**Source:** Races__races specialties.zip from dragonprime-reborn.ca

## Summary
A nature specialty (code `BC`) that summons animals in combat. Free to choose within a dragon-kill range (30–49 by default); outside it, it can be bought in the Hunter's Lodge for a limited number of dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code AR); core accepts only DA/MP/TS from the bundled modules. Details: (S): code AR is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen if the player has between `mindk` and `maxdk`-1 dragon kills, or has bought it.
- **Lodge purchase:** outside the DK range the Lodge shows "Study Beast Calling (`cost` points)". J. C. Petersen checks points and that it is not already bought; the potion sets the specialty immediately, spends `cost` points and sets `bought`. After `dklast` dragon kills `bought` is cleared.
- **Fight skills** (cost in use points):
  - Swarm of Flies (1) – 5 rounds, skill/3 minions doing 1–2 damage each (none below skill 2).
  - Phoenix (2) – 5 rounds, regenerate HP equal to level each round.
  - Spirit Wolf (3) – 5 rounds, attack and defence each x1 or x1.5 (random).
  - Dragon (5) – 4 rounds of invulnerability.
  Too few points gives a 1-round failure buff (text copied from Arcane Runes).
- **Skill growth:** every 3 skill levels gives an extra use. New day: uses = skill/3, +1 if this is the specialty (always +1 regardless of `specialtybonus`).
- **Dragon kill:** skill and uses reset; counts DKs since purchase.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many dks do you need before the specialty is available? | 30 |
| maxdk | Maximum dks for which this specialty is available? | 50 |
| cost | Cost of Specialty in Lodge Points | 75 |
| dklast | After purchase in the lodge this specialty wears off after this many dks | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Beast Calling | 0 |
| uses | Uses of Beast Calling allowed | 0 |
| bought | Has Beast Calling Specialty been bought | 0 |
| dksince | How many dks since the player purchased the specialty | 0 |

## Hooks
- `choose-specialty` – offers the specialty (in range or bought).
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – registers code `BC`, colour `` `@ ``.
- `dragonkill` – resets skill/uses, counts down the purchase.
- `pointsdesc` – lodge description (only outside the DK range).
- `lodge` – purchase link.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `BC` or `AR`.

## Notes
- Uninstall also wipes code `AR` (Arcane Runes / Archer players lose their specialty).
- Spirit Wolf calls `e_rand(2,3,4)`; the third argument is ignored. The Dragon buff's `minion` key is not a valid buff key; only `invulnerable` has an effect. Its wear-off text for Spirit Wolf mentions vines (copy/paste).
- `lodge` condition lacks parentheses (link shows at or above `maxdk` even after buying; the run page refuses via `bought`). `op=yes` relies on nav flow rather than re-checking points.
