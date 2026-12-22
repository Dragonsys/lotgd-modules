# Death Door Potions

`classic-lotgd/deathdoorpotion.php` · **Category:** Potions · **Version:** 1.3 · **Author:** CortalUX, modified by DaveS
**Requires:** potionshop 1.0 (CortalUX)
**Source:** deathdoorpotion.zip from dragonprime-reborn.ca

## Summary
An expensive potion sold in CortalUX's potion shop that lets a dead player resurrect themselves immediately from the Shades.

## Resurrection compatibility
**Not planned for conversion.** I'm not bringing the death door potion over.

## What it does
- **Potion shop:** "Buy a Death's Door Potion" for `pCost` gold (default 15,000). With `limit` on, a player can hold only one and use only one per system new day. With `expire` on, unused potions vanish at the next system new day.
- **Using it:** while dead (and not in a fight), the potion appears as a clickable icon in the character stats. Drinking it sends the player to `newday.php?resurrection=true`, i.e. a normal resurrection, and posts a news line.
- Users with `SU_EDIT_USERS` get a free potion on every page when `adminPotion` is on.
- **Install:** copy `modules/deathdoorpotion/deathdoorpotion/images/deathdoorpotion/` (potion.gif, potionclear.gif) to the game's `images/deathdoorpotion/` folder. The readme (`modules/deathdoorpotion/deathdoorpotion/readme.txt`) is a copy of another potion's readme and only says to copy the folders and install.

## Settings
| Setting | Description | Default |
|---|---|---|
| expire | Potion expires at the system new day | 0 |
| limit | Only one potion per player per system new day | 1 |
| detbuy | Allow users to buy Death Door potions | 1 |
| pCost | Cost of a Death Door potion | 15000 |
| adminPotion | Admins (user editors) have unlimited potions | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| detPot | Has a Death Door potion | 0 |
| usedtoday | Used a potion today | 0 |

## Hooks
- `newday-runonce` – resets `usedtoday` for everyone (and clears potions if `expire`).
- `backpack` – lists potions in the potion shop backpack.
- `charstats` – clickable potion icon while dead.
- `potionshop-list` – adds the product to the shop.
- `newday` – news line after a potion resurrection.

## Database & files
Updates `module_userprefs` directly at system new day. Images in `modules/deathdoorpotion/deathdoorpotion/images/deathdoorpotion/` must be copied to `images/deathdoorpotion/`.

## Notes
- Buying sets the potion count to 1 rather than adding one, so with `limit` off a player who buys a second potion pays again but still holds only one.
