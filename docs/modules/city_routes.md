# City Routes

`classic-lotgd/city_routes.php` · **Category:** Cities · **Version:** 1.0.0 · **Author:** MarcTheSlayer
**Requires:** city_creator 1.0.1
**Source:** Cities__city_creator_v1.0.1beta.zip from dragonprime-reborn.ca

## Summary
An add-on to City Creator that limits which cities can be travelled to from each city, so you can build route networks.

## What it does
- Adds a "Routes" text area to each city in the City Creator editor, with a list of the active and inactive city names as a reminder.
- If a city's routes list is empty, travel from it is unrestricted. Otherwise only the listed city names (comma separated, case sensitive) are offered as travel destinations from that city.
- If `blocknav` is on, it also blocks the cities-module travel links to blocked destinations, for setups where other city modules (citygeneric1, icetown, ghosttown, ...) add their own travel links.
- City Creator shows each city's routes in its list (green = active, red = inactive).

## Settings
| Setting | Description | Default |
|---|---|---|
| blocknav | Also block the travel nav link when a city is blocked | (off) |

## Player preferences
None.

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| routes | Comma-separated list of cities reachable from this city | (empty) |

## Hooks
- `cityinvalidatecache`: clears its route cache.
- `cityprerequisite`: blocks destinations not in the current city's routes.

## Database & files
Reads `module_objprefs` and `cities`. No tables.

## Notes
- `getmoduleinfo()` queries the `cities` table when the module is opened for editing, so it errors if city_creator's table does not exist.
- Spaces after commas are not trimmed, so "A, B" will not match "B".
- Has an empty `run()` function.
