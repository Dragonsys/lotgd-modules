# Specialty - Psionic Skills

`classic-lotgd/specialtypsionicskills.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** dvd871
**Requires:** None
**Source:** Specialties__specialtypsionicskills.zip from dragonprime-reborn.ca

## Summary
A mind-power specialty (code `PS`) with four combat skills, optionally gated by dragon kills and donation points. Its code clashes with Profit Skills.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code PS); core accepts only DA/MP/TS from the bundled modules. Details: (S): code PS is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered at new day if the player has at least `mindk` dragon kills and at least `cost` unspent donation points. Choosing it adds `cost` to the player's spent donation points.
- **Fight skills:**
  - Animal Telepathy (1) – level/2+2 minions, up to level/2+3 damage each, 5 rounds.
  - Iron Will (2) – defence x1.5 and enemy attack x0.5, 5 rounds.
  - Molecular Agitation (3) – level/2.5+1 minions, up to level/1.8+1 damage, 5 rounds.
  - Psychic Crush (5) – one hit for attack x2 to x4.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + 1 (the message mentions `specialtybonus`, but only 1 is added).
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 0 |
| cost | Donation points needed (and spent) to choose it | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Psionic Skills | 0 |
| uses | Uses of Psionic Skills allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer, intro text, point charge.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor` – code `PS`, colour `` `@ ``.
- `dragonkill` – resets skill/uses.
- `pointsdesc` – Lodge description when `cost` > 0.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `PS`.

## Notes
- **Code clash:** Profit Skills also uses `PS`; do not enable both.
- `specialtymodules` is not registered and its case is misspelled `specialtymodule`, so the module never maps its code to itself.
- Points are charged every time the specialty is chosen (each new day it is re-picked after a DK).
- Calls `tlschema("fightnav")` on every hook without restoring it.
