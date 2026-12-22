# Specialty - Grey Knight

`classic-lotgd/specialtygreyknight.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Admin Lexington, Alignment Ready Fixed by Zelion
**Requires:** None (optional: alignment)
**Source:** Specialties__specialtygreyknight.zip from dragonprime-reborn.ca

## Summary
A neutral-knight specialty (code `GK`) restricted to players with middling alignment, part of a set with the White and Black Knights. Its skills are strong (10-round x2–x3 boosts, one making the enemy unable to attack).

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Resurrection recognises only three specialties from the bundled modules, `DA`, `MP` and `TS`, so a new one with the code `GK` has nowhere to go. It is never offered (`specialty_onboarding.php:14,98,111`), its abilities are refused in combat (`specialty_combat.php:21-24`), and a player holding it fails the check at new day (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty whose `alignment` pref is strictly between `lowalignment` and `highalignment`, with at least `mindk` dragon kills and `cost` unspent points. On choosing, alignment is raised by `gain` (if the alignment module is active).
- **Fight skills** (cost in use points):
  - The Void (1) – level+2 rounds, regenerate level/3+1 HP and hit the enemy for level/3+1 each round.
  - Backslash (2) – 10 rounds, attack and defence x1.5.
  - Void Attack (3) – 10 rounds, attack and defence x2, enemy attack x0.
  - Smite (5) – 10 rounds, attack and defence x3, enemy attack and defence x0.1.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1). Prints "Your knightly calling has changed your alignment" but does not change anything (see Notes).
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| lowalignment | Above what alignment is required for this specialty? | 33 |
| highalignment | Below what alignment is required for this specialty? | 66 |
| mindk | How many DKs do you need before the specialty is available? | 0 |
| cost | How many points do you need before the specialty is available? | 0 |
| gain | How much Alignment is gained when specialty is chosen | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Grey Knight | 0 |
| uses | Uses of Grey Knight allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty (alignment, DK and points checks).
- `set-specialty` – intro text, points and alignment change.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` (registered twice) – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `GK`, colour `` `7 ``.
- `dragonkill` – resets skill and uses.
- `pointsdesc` – lodge points description (always shown).

## Database & files
No tables. Install migrates old `accounts.greyknight`/`greyknightuses` columns if present and sets every account with specialty `'1'` to `GK`. Uninstall clears `GK`.

## Notes
- Uses code `GK`, the same as specialtygeek; do not enable both.
- `set-specialty` subtracts `cost` from `donationspent` (refunds instead of charging).
- The newday line `($session['user']['alignment']==50);` is a no-op comparison.
- Install converts all players with old specialty code `'1'` to Grey Knight.
- Without the alignment module the alignment pref reads as empty/0, so the choose check fails and the specialty is never offered.
