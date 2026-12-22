# War Potions

`classic-lotgd/warpotion_addon.php` · **Category:** Clanwar · **Version:** 1.3 · **Author:** CortalUX
**Requires:** potionshop 1.0, clanwar 1.9
**Source:** Clans__clanwarpack.zip from dragonprime-reborn.ca

## Summary
An add-on to CortalUX's clan war pack. During a clan war, players can buy war potions at the potion shop; drinking one makes every forest victory add extra war points to their side for a limited real-time period, after which they lose half their hitpoints.

## What it does
- Only active while the clanwar module's `warstat` setting is 2 (war running).
- **Potion shop**: adds "War Potions" to the `potionshop` list at `pCost` gold (default 1500). Each purchase adds one potion to the player's stock.
- **Character stats**: under "Click and use Items", one clickable potion icon per potion owned. Clicking one (only offered in the village, forest or superuser pages and not during a special event) drinks it: a timer of `tLast` real minutes (default 10) starts. While active, the stats show when the potion was taken and when it ends.
- **Forest victories** while the potion is active add a random `minP`–`maxP` (default 10–20) points to the player's war side via `clanwar_module_pointinc()`, and the clan's "Magic Points" total is reported to clanwar.
- **Wearing off**: on the next village, forest, inn, gardens, gypsy, healer, armour, weapons, rock or stables page after the time is up, the player is redirected to an "Ouch!!!" page: hitpoints are halved and `ffReset` forest turns (default 0) are lost.
- If `adminPotion` is on, users with SU_EDIT_USERS have their stock set to 1 on every stats render (unlimited potions).
- With the `movepotion` module's "check_show" pref, the backpack lists the number of war potions owned.

## Settings
| Setting | Description | Default |
|---|---|---|
| warbuy | Allow users to buy war potions? | 1 |
| tLast | Time for potions to last (real minutes, 1–120) | 10 |
| pCost | Cost of war potions (gold) | 1500 |
| adminPotion | Admins (SU_EDIT_USERS) have unlimited war potions | 1 |
| ffReset | Forest fights lost when the potion wears off | 0 |
| minP | Minimum war points per victory (1–120) | 10 |
| maxP | Maximum war points per victory (1–120) | 20 |
| inc | Hidden; last point increment, passed to clanwar | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| warPot | War potions owned (declared twice; the bool declaration overrides the int one) | 0 |
| secLast | Potion duration in seconds | 0 |
| start | Time the potion was drunk | 0 |

`usPot` (potion active) is used but not declared. Clan preference (`prefs-clans`): `mgic` (Magic points, default 0).

## Hooks
- `clanwar-points`: adds the clan's `mgic` value as "Magic Points".
- `backpack`: lists potions owned (movepotion integration).
- `charstats`: potion icons / timer display.
- `potionshop-list`: adds the war potion to the potion shop.
- `battle-victory`: awards war points for forest fights while active.
- `village`, `forest`, `header-inn`, `header-gardens`, `header-gypsy`, `header-healer`, `header-armor`, `header-weapons`, `header-rock`, `header-stables`: check whether the potion has expired and redirect to the "end" page.

## Database & files
- No tables. Uses module/clan prefs only.
- Expects images `images/warpotion_addon/potion.gif` and `potionclear.gif` and the `ddrivetip()` tooltip JavaScript (supplied by other parts of the clan war pack); neither is in this module's folder.

## Notes
- Sets `allowanonymous`; with `override_forced_nav` false, logged-in players still go through forced navigation, so the run ops are only reachable via offered links.
- The point increment is passed through a global module setting (`inc`) rather than a parameter, so simultaneous victories by different players can use each other's value.
- `warpotion_addon_left()` formats the duration with `date()` on a seconds count, which gives wrong hours (e.g. `date("g", 600)` is 12) and is timezone dependent; the expiry check also compares "h:i" strings, so it can trigger early or late around 12-hour wraparound.
- The "end" page and expiry redirect apply even if the player is not in a clan.
