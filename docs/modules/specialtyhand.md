# Specialty - Hand Techniques

`classic-lotgd/specialtyhand.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** Specialties__specialtyhand.zip from dragonprime-reborn.ca

## Summary
An assassin-style martial specialty (code `HT`) with enemy-weakening skills. Available from 25 dragon kills by default. Balanced and cleanly written apart from swapped nav labels.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code HT); core accepts only DA/MP/TS from the bundled modules. Details: (S): code HT is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty, at least `mindk` dragon kills and `cost` unspent points.
- **Fight skills** (cost in use points, all 5 rounds; nav labels for 2 and 3 are swapped, see Notes):
  - Shadowbind (1) – enemy attack and defence x0.7.
  - Aphonia (2) – attack and defence x1.3, enemy attack and defence x0.7.
  - Rock Seal (3) – enemy attack and defence x0.2.
  - Last Breath (5) – attack and defence x1.6, lifetap 1.2.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1 regardless of `specialtybonus`).
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 25 |
| cost | How many points do you need before the specialty is available? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Hand Techniques | 0 |
| uses | Uses of Hand Techniques allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – registers code `HT`, colour `` `) ``.
- `dragonkill` – resets skill and uses.
- `pointsdesc` – lodge points description (always shown).

## Database & files
No tables. Uninstall clears `specialty` for accounts with `HT`.

## Notes
- The fight nav labels the 2-point skill "Rock Seal" and the 3-point skill "Aphonia", but the buffs applied are the other way round.
- `set-specialty` subtracts `cost` from `donationspent` (refunds instead of charging); harmless at the default 0.
