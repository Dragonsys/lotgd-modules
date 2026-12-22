# Home Potions

`classic-lotgd/homepotions.php` · **Category:** Potions · **Version:** 1.1 · **Author:** CortalUX
**Requires:** potionshop 1.0, house 1.75
**Source:** homepotions.zip from dragonprime-reborn.ca

## Summary
Adds a "Home Potion" to CortalUX's potion shop that teleports the player to a house they have a key to. Players can buy potions one at a time or subscribe to receive one every new day.

## Resurrection compatibility
**Not planned for conversion.** I chose to leave the Home Potion out.

## What it does
- **Potion shop listing** (`potionshop-list`): "Home Potions" at `pCost` gold (minimum 1), if `hombuy` is on. The shop page offers "Buy a Potion" (costs `pCost` gold from hand) and "Subscription Options" (subscribe/unsubscribe).
- **Subscription:** each new day the price is taken from gold on hand, else the bank, else hand+bank combined; if the player cannot pay, the subscription is cancelled and a system mail is sent.
- **Setting the destination:** while inside a house (house module, `lo=house`) a "Set/Change your Potion Home" nav appears under "Potions".
- **Using:** potions show as clickable icons in the character stats ("Home Potions") but only on village, forest and superuser pages; elsewhere a greyed icon with "cannot be used here" is shown. Drinking moves the player's location to the house's village and gives a "MindMove" link into the house, using up one potion. If the house is gone, nothing is consumed.
- Each time house navs are built, if the player no longer holds a key to the saved house, the destination is reset and a system mail is sent.
- If `adminPotion` is on, users with Edit Users permission always have 1 potion.
- Potion count is shown in the potion shop's backpack view.
- **Install:** copy the bundled images folder (`modules/homepotions/images/homepotions/potion.gif`, `potionclear.gif`) to the game's `images/homepotions/`.

## Settings
| Setting | Description | Default |
|---|---|---|
| hombuy | Allow users to buy home potions | 1 |
| pCost | Cost of home potions (gold) | 1500 |
| adminPotion | Admins (Edit Users) have unlimited home potions | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| homPot | Number of home potions | 0 |
| potHome | House id the potion returns to | 0 |
| subs | Subscribed to daily potions | 0 |

## Hooks
- `backpack` – potion count in the potion shop backpack.
- `housenavs` – resets the destination if the player lost their key.
- `charstats` – potion icons.
- `potionshop-list` – shop entry.
- `footer-runmodule` – "Set Potion Home" nav inside houses.
- `newday` – subscription billing.

## Database & files
Reads `accounts` and the house module's `housekeys` table and `housesize`/`village` prefs. Images in `modules/homepotions/images/homepotions/`; readme at `modules/homepotions/readme.txt`.

## Notes
- The "use" step looks up `potHome` as an account id and reads house prefs for that account, so it assumes house ids equal owner account ids, as in the house module.
- The charstat tooltip uses `ddrivetip()`/`hideddrivetip()`, JavaScript that must be supplied by the potion shop or template.
- The `potionshop-list` code reads/sets an undefined `hombuyloc` setting; it has no effect.
