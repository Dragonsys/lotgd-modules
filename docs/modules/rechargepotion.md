# Recharge Potions

`classic-lotgd/rechargepotion.php` · **Category:** Potions · **Version:** 1.2 · **Author:** CortalUX
**Requires:** potionshop 1.0
**Source:** potionpack.zip from dragonprime-reborn.ca

## Summary
Adds a "Recharge Potion" to CortalUX's Potion Shop. Drinking one (by clicking its icon in the character stats) gives the player one level in their current specialty.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the recharge potion out of Resurrection Enhanced.

## What it does
- **Potion Shop:** lists "Recharge Potions" for `pCost` gold (default 1500) with the effect "Recharges your innate skills." Buying adds one to `recPot`.
- **Character stats:** under "Click and use Items", one potion icon per potion owned. In the village, forest or superuser pages the icons are clickable; elsewhere a greyed icon says they cannot be used here.
- **Drinking:** −1 potion, then `increment_specialty()` for the player's current specialty (one skill level, which usually also adds uses), and a nav back to the village.
- **Backpack** (`potionshop` backpack view): shows how many potions the player has.
- **Admins** (`SU_EDIT_USERS`) with `adminPotion` on always have 1 potion (refilled on every page).

## Settings
| Setting | Description | Default |
|---|---|---|
| recbuy | Allow users to buy recharge potions? | 1 |
| pCost | Cost of recharge potions | 1500 |
| adminPotion | Admins have unlimited access to recharge potions? | 1 |
| recbuyloc | Allow buying recharge potions in all cities? | 1 |
| recbuylocw | If not, which city | main village |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| recPot | Recharge potions owned | 0 |

## Hooks
- `potionshop-list` — shop entry.
- `charstats` — clickable potion icons.
- `backpack` — potion count.

## Database & files
Expects images `images/rechargepotion/potion.gif` and `potionclear.gif` in the game's `images/` folder; they are not included in this repo's module folder. Uses the `ddrivetip` tooltip JavaScript supplied by `potionshop`.

## Notes
- With `recbuyloc` off, the availability condition is never true, so the potion shows as "Only available in …" everywhere, including the configured city.
- Marked `allowanonymous`; the `use` and `shop` ops trust the navigation that led to them and do not check the potion count or location again.
- Using a potion from the forest during a fight shows only a village nav; the fight state remains in the session.
- Specialty levels are permanent progress, so this is effectively buying skill levels with gold.
