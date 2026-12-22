# Specialty - Dragoon Specialty

`classic-lotgd/specialtydragoon.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** The Great Orator
**Requires:** None
**Source:** Specialties__specialtydragoon.zip from dragonprime-reborn.ca

## Summary
A warrior specialty (code `dgr`) themed on fighting the Green Dragon, with mild heal/defence/attack buffs and one strong 10-round fury. Generated with Lonny's Module Builder template; the castle library part is non-functional.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The core accepts only the bundled Dark Arts, Mystical Powers and Thieving Skills (`DA`, `MP`, `TS`), and this module would add `dgr` as a fourth. Nobody is ever offered it (`specialty_onboarding.php:14,98,111`), combat refuses its abilities (`specialty_combat.php:21-24`), and a player who held it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to players with no specialty and at least `mindk` dragon kills. Choosing it adds `cost` to `donationspent` (no points check).
- **Fight skills** (cost in use points):
  - Dragoon Heal (1) – 5 rounds, regenerate level+5 HP per round.
  - Dragoon Dodge (2) – 5 rounds, defence x1.1.
  - Dragoon Attack (3) – 5 rounds, attack x1.1.
  - Dragoon Fury (5) – 10 rounds, attack x2, damage shield 1.1, regenerate level+5 HP per round.
  Too few points gives a 1-round "skill failed" buff.
- **New day:** uses = skill/3, +1 if this is the specialty (flat +1 regardless of `specialtybonus`).
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 0 |
| cost | How many points do you need before the specialty is available? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Dragoon Specialty Skills | 0 |
| uses | Uses of Dragoon Specialty Skills allowed | 0 |

## Hooks
- `apply-specialties` – applies buffs, deducts uses.
- `castlelib` – reacts to `op69=tactics` (see Notes).
- `castlelibbook` – adds an invisible library nav.
- `choose-specialty` – offers the specialty.
- `dragonkill` – resets skill and uses.
- `fightnav-specialties` – skill links.
- `incrementspecialty` – skill gain.
- `newday` – recalculates uses.
- `pointsdesc` – lodge points description when `cost` > 0.
- `set-specialty` – intro text, charges `cost`.
- `specialtycolor`, `specialtymodules`, `specialtynames` – registers code `dgr`, colour `` `q ``.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `dgr`.

## Notes
- Library book is broken template output: `castlelibbook` prints ". (3 Turns)" and adds a hidden blank-label nav with `op69=Dragoon Specialty`, while `castlelib` handles `op69=tactics`. Any other module's "tactics" book therefore also gives Dragoon +1 skill/use and costs 3 extra turns (the same happens in specialty_whitelighterskills).
- `pointsdesc` outputs undefined `$format`/`$str` when `cost` is 0 (the default).
- `specialtynames` lists the name whenever `cost` <= available points, i.e. always at cost 0.
- `effectnodmg` is not a real buff key (should be `effectnodmgmsg`).
