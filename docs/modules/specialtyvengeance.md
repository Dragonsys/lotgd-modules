# Specialty - Vengeance

`classic-lotgd/specialtyvengeance.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Alan Thomson
**Requires:** None
**Source:** Specialties__specialtyvengeance.zip from dragonprime-reborn.ca

## Summary
A forest-magic revenge specialty (code `VN`) for a survivor of a dragon attack, with four skills. Optionally gated by dragon kills and donation points.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Its specialty code `VN` is not one of the three the core accepts (`DA`, `MP`, `TS`). The new-day code stops with "Invalid bundled identity" (`lib/newday_daily.php:96-97`), the specialty choice lists only the three bundled modules (`lib/specialty_onboarding.php:13-21`), and combat has nothing for it (`lib/specialty_combat.php:58-62`).

## What it does
- **Choosing:** offered at new day if the player has `mindk` dragon kills and `cost` unspent donation points (nothing is spent).
- **Fight skills:**
  - Splinter (1) – skill/3 minions doing 1–2 damage each, 5 rounds.
  - Vitality (2) – regenerate level HP per round, 5 rounds.
  - Hatred (3) – attack and defence x1 to x1.5 (random), 5 rounds.
  - Family Spirit (5) – enemy attack and defence x0, 5 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + 1.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 0 |
| cost | Donation points needed before the specialty is available | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Vengeance | 0 |
| uses | Uses of Vengeance allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames` (only for staff, players with `mindk` DKs or enough points), `specialtycolor`, `specialtymodules` – code `VN`, colour `` `7 ``.
- `dragonkill` – resets skill/uses.
- `pointsdesc` – Lodge description (always shown, even when `cost` is 0).

## Database & files
No tables.

## Notes
- **Uninstall bug:** clears specialty `AR` as well as `VN`, which wipes Arcane Runes players' specialty.
- Splinter has 0 minions until the player has 3 skill levels, so it does nothing early on.
- `set-specialty` subtracts an undefined `$cost` (effectively 0).
- The failure buff is named `ar0`, which can collide with Arcane Runes' failure buff.
