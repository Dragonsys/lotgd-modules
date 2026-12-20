# Specialty - Tactics

`classic-lotgd/specialtytacticsskills.php` · **Category:** Specialties · **Version:** 1.31 · **Author:** Rewritten by Enderandrew, original by Lonny Luberts, based on work by Sixf00t4
**Requires:** None (optional book in `lonnycastle`'s library)
**Source:** Specialties__specialtytacticsskills.zip from dragonprime-reborn.ca

## Summary
A strategy specialty (code `TA`, "Tactics Skills") with four combat skills, unlocked by dragon kills. Also adds "The Art of War" to Lonny's Castle library.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code TA); core accepts only DA/MP/TS from the bundled modules. Details: (S): code TA is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered at new day once the player has `mindk` dragon kills. Choosing it adds `cost` to spent donation points.
- **Fight skills:**
  - Higher Ground (1) – attack and defence x1.3, 5 rounds.
  - Flank (2) – enemy defence x0, 2 rounds.
  - Weak Spot (3) – attack x1.8, 7 rounds.
  - Ambush (5) – level/2+2 mercenary minions, up to level/2+4 damage, 5 rounds.
- **Castle library:** "The Art of War (3 Turns)" in the `lonnycastle` library; reading costs 3 turns and gives +1 Tactics skill and +1 use.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + 1.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 10 |
| cost | Donation points charged when chosen | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Tactics Skills | 0 |
| uses | Uses of Tactics Skills allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer, intro text, point charge.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames` (only for staff, players with `mindk` DKs or enough points), `specialtycolor`, `specialtymodules` – code `TA`, colour `` `7 ``.
- `dragonkill` – resets skill/uses.
- `pointsdesc` – Lodge description.
- `castlelib`, `castlelibbook` – the library book.

## Database & files
No tables. Uninstall clears `TA`. `modules/specialtytacticsskills/readme.txt` only says to copy the file and activate it.

## Notes
- If `cost` is set, choosing does not check points before charging them.
- The library book does not check for 3 turns (turns can go negative) and gives the point to any player.
- `pointsdesc` outputs undefined variables when `cost` is 0.
- Specialty Quidditch's uninstall also clears `TA`.
