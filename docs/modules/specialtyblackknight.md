# Specialty - Black Knight

`classic-lotgd/specialtyblackknight.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Admin Lexington, Alignment Ready Fixed by Zelion
**Requires:** None (optional: alignment)
**Source:** Specialties__specialtyblackknight.zip from dragonprime-reborn.ca

## Summary
An evil-knight specialty (code `BK`) restricted to players with low alignment and 25+ dragon kills. Its skills are very strong (one makes the enemy harmless for 10 rounds), and it lowers the player's alignment every day. Part of a set with the White and Grey Knight specialties.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The core accepts only the bundled Dark Arts, Mystical Powers and Thieving Skills (`DA`, `MP`, `TS`), and this module would add `BK` as a fourth. Nobody is ever offered it (`specialty_onboarding.php:14,98,111`), combat refuses its abilities (`specialty_combat.php:21-24`), and a player who held it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty whose `alignment` module pref is at or below `alignment` (33), with at least `mindk` dragon kills and `cost` unspent points.
- **On choosing:** intended to charge `cost` and lower alignment by `loss` (see Notes).
- **Fight skills** (cost in use points):
  - Dark Death (1) – level+5 rounds, one minion hitting for exactly the player's level each round.
  - Cleave (2) – 10 rounds, level/3+1 minions hitting for up to level x 1.5.
  - Withering Disease (3) – 10 rounds, enemy attack and defence x0 (enemy cannot hurt the player).
  - Smite (5) – 10 rounds, enemy attack and defence x0.1, player attack and defence x2.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + 1 if this is the specialty (flat +1 regardless of `specialtybonus`). Black Knights lose 1 alignment per day when the alignment module is active.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| alignment | What is the alignment requirement for this specialty? (maximum) | 33 |
| mindk | How many DKs do you need before the specialty is available? | 25 |
| cost | How many points do you need before the specialty is available? | 0 |
| loss | How much Alignment is lost when specialty is chosen | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Black Knight | 0 |
| uses | Uses of Black Knight allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty (alignment, DK and points checks).
- `set-specialty` – intro text, points and alignment change.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses, -1 alignment.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `BK`, colour `` `) ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Install migrates old `accounts.blackknight` / `blackknightuses` columns into module prefs and drops them, then sets every account with specialty `'1'` to `BK`. Uninstall clears `BK`.

## Notes
- Install converts all players with specialty code `'1'` to Black Knight; on old installs that code may belong to another specialty.
- `set-specialty` subtracts `cost` from `donationspent`, i.e. refunds points instead of charging them (no effect at the default cost 0).
- The alignment loss reads setting `gain`, which does not exist, so `loss` is never applied.
- The newday hook calls `align()` from `modules/alignment/func.php` without including it; it only works if the alignment module has already loaded that file in the same request, otherwise it is a fatal undefined-function error.
- A `pointsdesc` case exists (and says "White Knight") but the hook is never registered.
- Withering Disease and Smite are far stronger than typical specialty skills.
