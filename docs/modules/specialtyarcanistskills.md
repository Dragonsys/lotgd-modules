# Specialty - Arcanist Skills

`classic-lotgd/specialtyarcanistskills.php` · **Category:** Specialties · **Version:** 1.1 · **Author:** Lightbringer, modified by Enderandrew
**Requires:** None (optional tie-in with lonnycastle)
**Source:** Specialties__specialtyarcanistskills0.zip from dragonprime-reborn.ca

## Summary
A spellcaster specialty (code `AS`) with four combat skills, including dragon-form transformations, plus a book in Lonny's Castle library that raises the skill. Available from 0 DKs by default.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Specialty `PS` would be a fourth choice, and the core allows only `DA`, `MP` and `TS` from the bundled modules. The specialty choice never lists it (`specialty_onboarding.php:14,98,111`); a player who somehow had it would find combat refusing its abilities (`specialty_combat.php:21-24`) and the new-day check failing (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty, at least `mindk` dragon kills and at least `cost` unspent donation points. Choosing it adds `cost` to `donationspent`.
- **Fight skills** (cost in use points):
  - Magical Jolt (1) – 5 rounds, one minion hitting for up to level/2+2.
  - Concentrated Blast (2) – 5 rounds; has no `minioncount`, so it deals no damage (see Notes).
  - Dragon Form (3) – 8 rounds, one minion hitting for up to level+4.
  - Greater Dragon Form (5) – 4 rounds, one minion hitting for 2x to 4x the player's attack stat.
  Too few points gives a 1-round "energies depleted" buff.
- **Skill growth:** every 3 skill levels gives an extra use. New day: uses = skill/3, +1 if this is the specialty (always +1, regardless of the `specialtybonus` value shown in the message).
- **Dragon kill:** skill and uses reset.
- **Castle library (lonnycastle):** "Book on Arcane Lore (3 Turns)" – costs 3 turns and gives +1 skill and +1 use.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 0 |
| cost | How many points do you need before the specialty is available? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Arcanist Skills | 0 |
| uses | Uses of Arcanist Skills allowed | 0 |
| change | Amount of times allowed to change weather (unused) | 0 |

## Hooks
- `apply-specialties` – applies buffs, deducts uses.
- `fightnav-specialties` – skill links.
- `incrementspecialty` – skill gain.
- `castlelibbook` – lists the library book and its nav link.
- `castlelib` – handles reading the book (`op69=arcanist`).
- `choose-specialty` – offers the specialty.
- `dragonkill` – resets skill and uses.
- `newday` – recalculates uses.
- `pointsdesc` – lodge points description when `cost` > 0.
- `set-specialty` – intro text, charges `cost`.
- `specialtycolor`, `specialtynames` – registers code `AS`, colour `` `@ ``.
- `specialtymodules` – registered, but the code handles `specialtymodule` instead (see Notes).

## Database & files
No tables. `modules/specialtyarcanistskills/readme.txt` – original readme (copy file, activate).

## Notes
- Uninstall resets accounts with specialty `PS` (left over from the Psionic module it was copied from), not `AS`, so Arcanist players keep a specialty code with no module behind it.
- The `specialtymodules` hook case is misspelled `specialtymodule`, so other modules that look up the owning module of a specialty (e.g. to grant skill points) cannot find this one.
- Concentrated Blast lacks `minioncount` and uses schema `specialtypsionicskills`; it is effectively a no-op for 2 points.
- The library book works for any player (no specialty check) and subtracts 3 turns without checking the player has 3 (the library only requires 1+), so turns can go negative.
- The `change` pref is never used.
- specialtyarcanerunes' uninstall also clears specialty `AS`.
