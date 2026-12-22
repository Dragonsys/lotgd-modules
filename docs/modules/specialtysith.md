# Specialty - Sith

`classic-lotgd/specialtysith.php` · **Category:** Specialties · **Version:** 1.00 · **Author:** Pulni4kiya
**Requires:** None
**Source:** Specialties__specialtysith0.zip from dragonprime-reborn.ca

## Summary
A Star Wars "dark side of the Force" specialty (code `FS`) with four Force powers. Can optionally keep skill levels across dragon kills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The core accepts only the bundled Dark Arts, Mystical Powers and Thieving Skills (`DA`, `MP`, `TS`), and this module would add `FS` as a fourth. Nobody is ever offered it (`specialty_onboarding.php:14,98,111`), combat refuses its abilities (`specialty_combat.php:21-24`), and a player who held it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered at new day if the player has at least `mindk` dragon kills and `cost` unspent donation points. No points are actually spent.
- **Fight skills:**
  - Force Rage (1) – attack x(1.3 + level/10), 10 rounds.
  - Force Grip (2) – one minion hitting level/2 to level x1.5+3, 5 rounds.
  - Force Drain (4) – attack and defence x(1.3 + level/20), lifetap 2.0, 3 rounds.
  - Force Lightning (5) – one minion hitting level x3 to level x5.5+3, 3 rounds.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + 1.
- **Dragon kill:** uses reset; skill reset to 0, or (if `stdk` is on) kept and increased by 1.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 0 |
| cost | Donation points needed before the specialty is available | 0 |
| stdk | Do the skills stay after DK? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in the Force | 0 |
| uses | Uses of the Force allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro text.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames` (only for staff, players with `mindk` DKs or enough points), `specialtycolor`, `specialtymodules` – code `FS`, colour `` `$ ``.
- `dragonkill` – resets or keeps skill.

## Database & files
No tables. Uninstall clears `FS`.

## Notes
- `set-specialty` subtracts an undefined `$cost` from `donationspent` (effectively 0); if it were defined this would refund rather than charge points.
- The new-day message always says 1 extra use whenever `specialtybonus` is non-zero; only 1 is given.
- With `stdk` on, skill keeps growing forever, so uses per day grow without limit across DKs.
