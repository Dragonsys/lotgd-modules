# Specialty - Lunarian Powers

`classic-lotgd/specialtylunarianpowers.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Zena Silverwinds
**Requires:** None
**Source:** Specialties__specialtylunarianpowers.zip from dragonprime-reborn.ca

## Summary
A moon-magic specialty (code `LP`) built with Lonny's Module Builder template. Its buff values are extreme (e.g. x51 attack, x55 defence and +level+500 HP per round for 5 points), so it will trivialise combat if enabled unchanged. specialtygothrocker is a re-texted copy with identical numbers.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Specialty `LP` would be a fourth choice, and the core allows only `DA`, `MP` and `TS` from the bundled modules. The specialty choice never lists it (`specialty_onboarding.php:14,98,111`); a player who somehow had it would find combat refusing its abilities (`specialty_combat.php:21-24`) and the new-day check failing (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty and at least `mindk` dragon kills. Only a nav link is shown (the description is printed without a link). Choosing it adds `cost` to `donationspent` (no points check).
- **Fight skills** (cost in use points):
  - Lunarian Wisdom (1) – 3 rounds, attack x2.5, defence x2.9, lifetap 1.9, regenerate level+1 HP per round.
  - Powers of Ancient (2) – 15 rounds, enemy defence x0.
  - Wolves of the Moon (3) – 7 rounds, damage shield 25, plus level/2+7 minions hitting for up to level/2.
  - Ancient Moon Dragon (5) – 3 rounds, attack x51, defence x55, enemy defence x0, damage shield 1.6, lifetap 1.3, regenerate level+500 HP per round, plus level/2+9 minions.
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
| skill | Skill points in Lunarian Powers Skills | 0 |
| uses | Uses of Lunarian Powers Skills allowed | 0 |

## Hooks
- `apply-specialties` – applies buffs, deducts uses.
- `choose-specialty` – offers the specialty.
- `dragonkill` – resets skill and uses.
- `fightnav-specialties` – skill links.
- `incrementspecialty` – skill gain.
- `newday` – recalculates uses.
- `pointsdesc` – lodge points description when `cost` > 0.
- `set-specialty` – intro text, charges `cost`.
- `specialtycolor`, `specialtymodules`, `specialtynames` – registers code `LP`, colour `` `7 ``.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `LP`.

## Notes
- The buff numbers (Wolves of the Moon and Ancient Moon Dragon especially) are game-breaking; review before enabling.
- `pointsdesc` outputs undefined `$format`/`$str` when `cost` is 0 (the default).
- `specialtynames` lists the name whenever `cost` <= available points, i.e. always at cost 0.
