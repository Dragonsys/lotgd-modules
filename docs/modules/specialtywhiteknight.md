# Specialty - White Knight

`classic-lotgd/specialtywhiteknight.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Admin Lexington, Alignment Ready Fixed by Zelion
**Requires:** None (uses `alignment` if active)
**Source:** Specialties__specialtywhiteknight.zip from dragonprime-reborn.ca

## Summary
A holy-knight specialty (code `WK`) for good-aligned players, with healing and strong buff skills. Gated by alignment, dragon kills and donation points; raises alignment every day.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It adds a specialty with the code `WK`, and the core takes only `DA`, `MP` and `TS`. Where the core enforces that, see `lib/newday_daily.php:96-97`, `lib/specialty_onboarding.php:13-21` and `lib/specialty_combat.php:58-62`.

## What it does
- **Choosing:** offered at new day if the player's alignment pref (from the alignment module) is at least `alignment`, they have `mindk` dragon kills and `cost` unspent donation points.
- **Fight skills:**
  - Healing Light (1) – regenerate level HP per round and enemy attack x0.75, for level+5 rounds.
  - Sword of Sunder (2) – attack and defence x1.5, 10 rounds.
  - Retribution (3) – attack and defence x2, enemy damage and defence x0.5, 10 rounds.
  - Smite (5) – attack and defence x3, enemy attack and defence x0.1, 10 rounds.
- **New day:** uses = skill/3 + 1; White Knights get +2 alignment each day (via the alignment module's `align()`).
- **Skill growth:** standard, extra use every 3 levels.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| alignment | Alignment requirement for this specialty | 66 |
| mindk | DKs needed before the specialty is available | 10 |
| cost | Donation points needed before the specialty is available | 0 |
| gain | Alignment gained when specialty is chosen | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in White Knight | 0 |
| uses | Uses of White Knight allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – gated offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` (registered twice) – uses and daily alignment gain.
- `incrementspecialty` – skill gain.
- `specialtynames` (only for staff, players with `mindk` DKs or enough points), `specialtycolor`, `specialtymodules` – code `WK`, colour `` `& ``.
- `dragonkill` – resets skill/uses.
- `pointsdesc` – Lodge description (always shown).

## Database & files
No tables. Install migrates old `accounts.whiteknight` columns and converts every account with specialty `1` to `WK`. Uninstall clears `WK`.

## Notes
- `set-specialty` does `donationspent -= cost`, i.e. it refunds points instead of charging. Harmless at the default `cost` 0, but with a cost set each pick gives free points.
- The `gain` setting is read into `$loss`, while `set-specialty` uses an undefined `$gain`, so no alignment is gained on choosing.
- Install rewrites specialty `1` (old Dark Arts code) to White Knight, like several other specialty modules in this batch.
- Smite and Retribution are very strong for their cost (10 rounds each).
- Without the alignment module the alignment pref reads as empty, so the specialty is only offered if `alignment` is set to 0 or lower.
