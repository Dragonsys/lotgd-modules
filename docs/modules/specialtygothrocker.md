# Specialty - Goth Rocker

`classic-lotgd/specialtygothrocker.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Justin (Diego) Holland based on Lunarian Powers by Zena Silverwinds
**Requires:** None
**Source:** Specialties__specialtygothrocker.zip from dragonprime-reborn.ca

## Summary
A rock-music specialty (code `GR`) built from the Lunarian Powers template. Its buff values are extreme (e.g. x51 attack, x55 defence and +level+500 HP per round for 5 points), so it will trivialise combat if enabled unchanged.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code GR); core accepts only DA/MP/TS from the bundled modules. Details: (S): code GR is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty and at least `mindk` dragon kills. Only a nav link is shown (the description is printed without a link). Choosing it adds `cost` to `donationspent` (no points check).
- **Fight skills** (cost in use points):
  - Power Cord (1) – 3 rounds, attack x2.5, defence x2.9, lifetap 1.9, regenerate level+1 HP per round.
  - Demonic Sound / Riff (2) – 15 rounds, enemy defence x0.
  - Blasting Amp (3) – 7 rounds, damage shield 25, plus level/2+7 minions hitting for up to level/2.
  - Distortion (5) – 3 rounds, attack x51, defence x55, enemy defence x0, damage shield 1.6, lifetap 1.3, regenerate level+500 HP per round, plus level/2+9 minions.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1 regardless of `specialtybonus`).
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 10 |
| cost | How many points do you need before the specialty is available? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Goth Rocker Skills | 0 |
| uses | Uses of Goth Rocker Skills allowed | 0 |

## Hooks
- `apply-specialties` – applies buffs, deducts uses.
- `choose-specialty` – offers the specialty.
- `dragonkill` – resets skill and uses.
- `fightnav-specialties` – skill links.
- `incrementspecialty` – skill gain.
- `newday` – recalculates uses.
- `pointsdesc` – lodge points description when `cost` > 0.
- `set-specialty` – intro text, charges `cost`.
- `specialtycolor`, `specialtymodules`, `specialtynames` – registers code `GR`, colour `` `7 ``.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `GR`.

## Notes
- The buff numbers (Blasting Amp and Distortion especially) are game-breaking; review before enabling.
- `pointsdesc` outputs undefined `$format`/`$str` when `cost` is 0 (the default).
- `specialtynames` lists the name whenever `cost` <= available points, i.e. always at cost 0.
