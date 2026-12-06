# Specialty - Merchant Skills

`modules/specialtymerchantskills.php` · **Category:** Specialties · **Version:** 1.41 · **Author:** Tizen
**Requires:** None
**Source:** Specialties__specialtymerchantskills.zip from dragonprime-reborn.ca

## Summary
A wealthy-merchant specialty (code `ME`) whose skills are themed on money (flashing wealth, bribes, hired help). No gold is actually spent. Available to everyone.

## What it does
- **Choosing:** offered on the new-day specialty screen to any player without a specialty.
- **Fight skills** (cost in use points):
  - Show of Wealth (1) – 2 rounds, enemy attack and defence x0.
  - House Call (2) – 8 rounds, regenerate HP equal to level each round.
  - Bribe (3) – 8 rounds, enemy attack x0.5.
  - Hired Goon (5) – 10 rounds, attack and defence x1.5.
  Too few points gives a 1-round failure buff.
- **New day:** uses = skill/3 + `specialtybonus` if this is the specialty.
- **Skill growth:** every 3 skill levels gives an extra use. **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Minimum DK for specialty (not used by the code) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Merchant Skills | 0 |
| uses | Uses of Merchant Skills allowed | 0 |

## Hooks
- `choose-specialty` – offers the specialty.
- `set-specialty` – intro text.
- `fightnav-specialties` – skill links.
- `apply-specialties` – applies buffs, deducts uses.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers code `ME`, colour `` `^ ``.
- `dragonkill` – resets skill and uses.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `ME`.

## Notes
- `mindk` is shown in settings but never checked.
- Hired Goon's schema is misspelled (`module-speciatlymerchantskills`); only affects translation.
