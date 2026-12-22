# Reverse Potions

`classic-lotgd/reversepotion.php` · **Category:** Potions · **Version:** 1.3 · **Author:** CortalUX
**Requires:** potionshop 1.0
**Source:** potionpack.zip from dragonprime-reborn.ca

## Summary
Adds a "Reverse Potion" to CortalUX's potion shop. Drinking one lets the player jump between villages for a few real-time minutes; when it wears off they are pulled back to their home city and lose half their hitpoints.

## Resurrection compatibility
**Not planned for conversion.** It is an add-on for CortalUX's potion shop, which is not planned either.

## What it does
- **Buying:** listed in the potion shop (`potionshop-list`) when `revbuy` is on, for `pCost` gold (default 1500). Each purchase adds one potion.
- **Drinking:** in a village (or the grotto), the character stats show a clickable potion icon per potion. Clicking it starts the effect, which lasts `tLast` real minutes (default 10).
- **While active:** the stats show one icon per valid village; clicking one moves the player straight to that village (newbie island is excluded). Outside villages the icons are greyed out. A stat line shows when the potion was taken and when it ends.
- **Wearing off:** on the next village, forest, inn, gardens, gypsy, healer, armor, weapons, rock or stables page after the time is up, the player is redirected: location set to the cities-module home city, hitpoints halved, `ffReset` turns lost (default 0).
- If `adminPotion` is on, users with Edit Users rights always have one potion.
- The backpack hook lists the potion count when the potion shop's backpack display is enabled.

## Settings
| Setting | Description | Default |
|---|---|---|
| revbuy | Allow users to buy reverse potions | 1 |
| tLast | Time potions last (real minutes, 1–120) | 10 |
| pCost | Cost of a reverse potion (gold) | 1500 |
| adminPotion | Admins (Edit Users) have unlimited potions | 1 |
| ffReset | Forest fights lost when the potion wears off | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| revPot | Number of reverse potions owned | 0 |
| secLast | Seconds the current potion lasts | 0 |
| start | Time the current potion was taken | 0 |
| usPot | Currently under a reverse potion | 0 |

## Hooks
- `backpack`: potion count.
- `charstats`: potion / destination icons and timer text.
- `potionshop-list`: shop entry.
- `village`, `forest`, `header-inn`, `header-gardens`, `header-gypsy`, `header-healer`, `header-armor`, `header-weapons`, `header-rock`, `header-stables`: expiry check and redirect.

## Database & files
No tables. Uses images `images/reversepotion/potion.gif`, `potionclear.gif`, `power.gif`, `powerclear.gif` from the game root; they are not in this module folder (the potion pack readme and images are under `modules/potionshop/potionpack/`). The tooltips call `ddrivetip()`, a JavaScript function the skin must provide.

## Notes
- The timer text uses `date("g")` on a duration, so a 10 minute potion reads as "12 hours and 10 minutes"; it is also affected by the server time zone.
- The "current location" icon links to the use page but is not registered with `addnav`, so clicking it goes to badnav.
- A `notAllowed` setting is read but not defined, so no villages can be excluded.
