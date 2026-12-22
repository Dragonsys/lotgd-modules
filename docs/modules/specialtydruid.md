# Specialty - Druide

`classic-lotgd/specialtydruid.php` · **Category:** Specialties · **Version:** 0.95 · **Author:** Michael Jandke
**Requires:** fertigkeiten 1.0, alignment 1.13
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German-language Druid specialty (code `DR`) from the "Fertigkeiten" (skills) system. Only neutral-aligned players with enough "Kochen und Pflanzenkunde" (cooking and herbalism) skill can choose it, and its powers stop working if the player leaves neutral alignment. All player text is in German.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Resurrection recognises only three specialties from the bundled modules, `DA`, `MP` and `TS`, so a new one with the code `DR` has nowhere to go. It is never offered (`specialty_onboarding.php:14,98,111`), its abilities are refused in combat (`specialty_combat.php:21-24`), and a player holding it fails the check at new day (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty who have at least `mindk` dragon kills, a fertigkeiten "kochen" value of at least `minkochen`, and (if alignment is active) alignment between the alignment module's `evilalign` and `goodalign` settings (neutral).
- **Fight skills** (shown only while neutral; cost in use points):
  - Schlingpflanze / Strangling vine (1) – 5 rounds, enemy defence x0.5.
  - Wölfe rufen / Call wolves (2) – 5 rounds, level/3+1 wolves hitting for up to level.
  - Heilung / Healing (3) – 1 round, heal level x 10 + dragon kills x 5.
  - Gestaltwandel / Shapeshift into a bear (5) – 5 rounds, attack x2.5, defence x2, plus an instant heal of 50% of max HP (can exceed max).
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` for Druids. A Druid who is no longer neutral is told the gods have withdrawn their powers (uses are still set, but the fight nav is hidden).
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.
- **Library (biblio module):** adds a "Druide" chapter under the specialties section describing Druids.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | From which DK the Druid is available | 0 |
| minkochen | Minimum "Kochen und Pflanzenkunde" (cooking and herbalism) value required (0–100) | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Levels as Druid | 0 |
| uses | Number of Druid uses | 0 |

## Hooks
- `choose-specialty` – offers the specialty (DK, herbalism and alignment checks).
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links (neutral only).
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses, warns non-neutral Druids.
- `incrementspecialty` – skill gain.
- `specialtynames` – lists the name only if the player meets the requirements.
- `specialtymodules`, `specialtycolor` – registers code `DR`, colour `` `2 ``.
- `dragonkill` – resets skill and uses.
- `biblio-spec` – library chapter for the biblio module.

## Database & files
No tables. Includes `lib/fert.php` (shipped with fertigkeiten as `modules/fertigkeiten/lib/fert.php`; it must be present in the game's `lib/` folder). Uninstall clears `DR`.

## Notes
- Calls `get_align()` without including `modules/alignment/func.php`; it only works if the alignment module has already loaded that file in the same request, otherwise it is a fatal undefined-function error.
- The source header asks users to publish all changes and email the server address to the authors (license request from the original German package).
- Text is stored in a single-byte encoding (umlauts show as broken characters on a UTF-8 server).
