# Specialty - Rogue

`classic-lotgd/specialtyrogue.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Miskatonic
**Requires:** None (optional book in `lonnycastle`'s library)
**Source:** specialtyrogue.zip (download id 16) from dragonprime-reborn.ca

## Summary
A D&D-style Rogue specialty (code `RO`, "Rogue Feats") with four combat skills, unlocked by dragon kills. Also adds a skill book to Lonny's Castle library.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**; a conversion is not planned. It would add a specialty with the code `RO`, and the core accepts only `DA`, `MP` and `TS` from the bundled modules. It is never offered (`specialty_onboarding.php:14,98,111`), its abilities are refused (`specialty_combat.php:21-24`), and a player who held it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered at new day once the player has `mindk` dragon kills. Choosing it adds `cost` to spent donation points.
- **Fight skills:**
  - Backstab (1) – attack x1.5, 5 rounds.
  - Uncanny Dodge (2) – defence x1.6, 5 rounds.
  - Reliable Talent (3) – enemy attack and defence x0.5, 5 rounds.
  - Dirty Fighting (5) – attack x10.5 and enemy defence x0.5, 3 rounds.
- **Castle library:** "Way of the Rogue (3 Turns)" in the `lonnycastle` library; reading costs 3 forest turns and gives +1 Rogue skill and +1 use.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + 1.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 5 |
| cost | Donation points charged when chosen | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Rogue Feats | 0 |
| uses | Uses of Rogue Feats allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer, intro text, point charge.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames` (conditional on DKs/points/staff), `specialtycolor`, `specialtymodules` – code `RO`, colour `` `2 ``.
- `dragonkill` – resets skill/uses.
- `pointsdesc` – Lodge description.
- `castlelib`, `castlelibbook` – the library book.

## Database & files
No tables. Uninstall clears `RO`.

## Notes
- `choose-specialty` only checks DKs, but `set-specialty` charges `cost` (default 5) points, so players without points go into deficit.
- The library book does not check that the player has 3 turns (turns can go negative), and gives the skill point to any player regardless of specialty.
- Dirty Fighting's x10.5 attack is very strong.
- `pointsdesc` outputs undefined variables when `cost` is 0.
