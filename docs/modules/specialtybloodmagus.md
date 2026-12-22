# Specialty - Blood Magus

`classic-lotgd/specialtybloodmagus.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Admin Lexington
**Requires:** None
**Source:** Specialties__specialtybloodmagus.zip from dragonprime-reborn.ca

## Summary
A blood-magic specialty (code `BM`), loosely based on the D&D prestige class, whose stronger skills scale with the player's current hit points. Available from 0 DKs by default.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Resurrection recognises only three specialties from the bundled modules, `DA`, `MP` and `TS`, so a new one with the code `BM` has nowhere to go. It is never offered (`specialty_onboarding.php:14,98,111`), its abilities are refused in combat (`specialty_combat.php:21-24`), and a player holding it fails the check at new day (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty, at least `mindk` dragon kills and `cost` unspent points.
- **Fight skills** (cost in use points):
  - Scarification (1) – 5 rounds, attack x2 and regenerate level-1 HP per round.
  - Homunculus (2) – lasts current HP/20 rounds; one minion hitting for exactly level/3.
  - Awaken Blood (3) – 5 rounds, attack x(HP/100 rounded + 1).
  - Bloodwalk (5) – level/3+1 rounds, attack x(HP/100 rounded).
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1 regardless of `specialtybonus`).
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 0 |
| cost | How many points do you need before the specialty is available? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Blood Magus | 0 |
| uses | Uses of Blood Magus allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` (registered twice) – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – registers code `BM`, colour `` `4 ``.
- `dragonkill` – resets skill and uses.
- `pointsdesc` – lodge points description (always shown, even at cost 0).

## Database & files
No tables. Uninstall clears `specialty` for accounts with `BM`.

## Notes
- `set-specialty` subtracts `cost` from `donationspent` (refunds instead of charging); harmless at the default 0.
- Bloodwalk's attack multiplier is HP/100 rounded: below 50 HP it is 0 (the player deals no damage for the duration), while very high HP gives huge multipliers. Awaken Blood scales the same way. Homunculus gets 0 rounds below 10 HP.
- Reads a `loss` setting that does not exist (unused).
