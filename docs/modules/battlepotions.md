# Battle Potions

`classic-lotgd/battlepotions.php` · **Category:** PQcomp · **Version:** 2.1 · **Author:** Lonny Luberts
**Requires:** altcurrency 1.11
**Source:** battlepotions.zip from dragonprime-reborn.ca

## Summary
A village shop that sells up to 20 admin-defined potions, paid for in alternate currencies, which players can drink during forest fights for one-round attack, defence or healing effects.

## Resurrection compatibility
**Not planned for conversion.** Needs Alternate Currencies (`altcurrency`), which is not converted.

## What it does
- **Shop** (village market nav "<owner>'s Battle Potions"): only in `shoploc` and only when `shopopen` is on (off by default). Lists every potion whose name is not "unset", with its type and price in its currency.
- **Buying**: the player types a quantity; the cost (price × quantity) is taken from the chosen `altcurrency` balance.
- **Using**: in non-PvP, non-training fights a "Battle Potions" nav section lists owned potions. Using one removes one from stock and applies a 1-round buff, scaled by player level × potion value (0–10):
  - Attack: deals level × value damage.
  - Defence: modifies the enemy's attack (see Notes).
  - Healing: regenerates level × value HP.
- **Character stats**: owned potions are listed under "Equipment Info".
- Potion settings and quantity prefs only exist while `altcurrency` is active.

## Settings
| Setting | Description | Default |
|---|---|---|
| shoploc | Village where the shop appears | game's main village name |
| shopowner | Shop owner's name | Woody |
| shopsex | Owner's sex (his/her) | his |
| shopopen | Is the shop open? | 0 |
| p1 … p20 | Potion name | unset |
| p*curr | Currency (from altcurrency list) | |
| p*cost | Cost | 0 |
| p*effect | Effect: def, atk, heal | def |
| p*val | Strength 0–10 | 0 |
| p*msg | Effect message | none |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenshop | Has visited the shop | 0 |
| p1quan … p20quan | Number of each potion owned | 0 |

## Hooks
- `fightnav`: adds potion navs to forest fights.
- `apply-specialties`: applies the potion buff when a potion link is used.
- `village`: shop nav.
- `charstats`: potion counts.

## Database & files
No tables. Reads/writes `altcurrency` prefs. Shop code is in `modules/lib/battlepotions.php` (identical copy in `modules/battlepotions/lib/battlepotions.php`).

## Notes
- **Defence potion bug:** it sets `badguyatkmod` (a multiplier) to `creatureattack − 2 × level × value`. That usually gives a large or negative multiplier instead of a small reduction.
- The value 10 enum entry is written `10 Unreal!` without a comma, so the setting's option list is malformed.
- The quantity is passed through `abs()`, so negative numbers cannot be used, but fractional quantities (e.g. 1.5) are accepted and stored.
- The shop code is only run when the script is `runmodule.php`.
