# City - Amwayr

`classic-lotgd/cityamwayr.php` · **Category:** Cities · **Version:** 1.6 · **Author:** Billie Kennedy
**Requires:** cities 1.0
**Source:** Cities__cityamwayr.zip from dragonprime-reborn.ca

## Summary
Adds a small extra village (default name Amwayr) to the cities travel system, reachable only from configured cities and with most services blocked. Intended as a template that can be copied for other cities.

## What it does
- **Travel**: players with at least `mindk` DKs and at least `cost` donation points received (total, not spent) see "Go to Amwayr" under More Dangerous Travel, but only when they are in the `travelfrom` or `travelto` city. Users with SU_EDIT_USERS get a superuser travel link from anywhere.
- **In Amwayr**: custom village text, title, clock and chat section (`village-cityamwayr`). The lodge, weapons, armour, clan, PvP, bank and (unless `showforest`) forest links are blocked, as are the cities, questbasics, house, klutz, abigail, crazyaudrey and zoo modules.
- The village gate offers "Visit the Campsite" (PvP) and, unless `worldmod` is set, "Travel to <travelfrom>" / "Travel to <travelto>" as dangerous travel while the player has turns or free travel left.
- PvP start text and win/loss news mention the campfire in this city.
- **Character stats**: shows "Free Travel" (remaining cities-module allowance) for all players on every page.
- The Lodge points description says access costs `cost` points (not used up).
- Renaming the village moves all players' locations; uninstall moves everyone in it to the capital.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the village | Amwayr |
| showforest | Is the forest available from here | 0 |
| travelfrom | Where you can travel from | capital |
| travelto | Where you can travel to | capital |
| cost | Donation points needed for city access (not spent) | 0 |
| mindk | Dragon kills needed for access | 0 |
| worldmod | Use the world module for travel instead of the cities module | 0 |

## Player preferences
None.

## Hooks
- `villagetext`: custom text, nav/module blocking.
- `village`: campsite and return travel links.
- `travel`: travel links to the city.
- `validlocation`, `moderate`: registers the location and chat section.
- `changesetting`: renames the location.
- `pvpstart`, `pvpwin`, `pvploss`: PvP texts.
- `pointsdesc`: Lodge description.
- `mountfeatures`: registered but not handled.
- `charstats`: Free Travel stat.

## Database & files
Updates `accounts.location` on rename/uninstall. No tables.

## Notes
- The city name is put into travel URLs without `urlencode()`, so names with spaces or special characters break the links.
- The access check compares `cost` with total donation points, not unspent points; nothing is charged.
- The `charstats` hook adds the Free Travel stat for every player, not only in this city.
- Has an empty `run()` function.
