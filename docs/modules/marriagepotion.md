# Marriage Potions

`classic-lotgd/marriagepotion.php` · **Category:** Potions · **Version:** 1.0 · **Author:** CortalUX
**Requires:** potionshop 1.0
**Source:** marriagepotion.zip from dragonprime-reborn.ca

## Summary
Sells a potion in CortalUX's potion shop that teleports a married player to the village their (online) spouse is in. Needs a marriage module that sets `accounts.marriedto` and the `potionshop` module.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- In the potion shop list (married players only, when `marbuy` is on): "Buy a Marriage Potion" for `pCost` gold (minimum 1). Buying adds one potion.
- Potions appear as clickable icons in the character stats under "Click and use Items" while the player is married to a real player. They are greyed out (with a tooltip) during a fight, on module pages, during a special event, or when the spouse is not logged in.
- Drinking a potion uses one and moves the player to the spouse's location, if that location is a valid village; otherwise nothing is used.
- With `adminPotion` on, superusers are given a potion every time stats are drawn (unlimited supply).
- The backpack (potionshop) shows how many potions the player carries.
- Install: copy the `images/marriagepotion/` folder into the game root (bundled at `modules/marriagepotion/images/marriagepotion/potion.gif`).

## Settings
| Setting | Description | Default |
|---|---|---|
| marbuy | Allow users to buy marriage potions | 1 |
| pCost | Cost of a marriage potion | 1200 |
| adminPotion | Admins have unlimited marriage potions | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| marPot | Number of marriage potions carried | 0 |

## Hooks
- `backpack` – shows the potion count.
- `charstats` – draws the potion icons/links; refills admins.
- `potionshop-list` – adds the potion to the shop.

## Database & files
- No tables; reads `accounts` (spouse's `loggedin`, `location`).
- Images: `modules/marriagepotion/images/marriagepotion/potion.gif` (copy to `images/marriagepotion/`). `potionclear.gif`, used for the greyed-out icon, is not in the archive.
- `modules/marriagepotion/readme.txt` – original readme.

## Notes
- The `use` page does not re-check that the player has a potion; it relies on the link only being offered when `marPot > 0`.
- The admin check `get_module_setting('adminPotion')==1&&$session['user']['superuser']&~SU_DOESNT_GIVE_GROTTO` is mis-parenthesised; in effect any non-zero superuser flag gets free potions.
- Tooltips call `ddrivetip()`/`hideddrivetip()`, JavaScript that must be supplied by the skin or another module.
