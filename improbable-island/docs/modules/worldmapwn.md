# World Map (worldmapwn)

`improbable-island/modules/worldmapwn.php` · **Category:** World Map · **Version:** 0.4.2 · **Author:** Cousjava
**Requires:** staminasystem 1.0
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished rewrite of the world map (by Cousjava, 2012) using a hex grid and Battle for Wesnoth terrain graphics and map files, meant to replace worldmapen. It is a work in progress: the map file reader is broken, so travel does not work. It needs the Stamina system, the cityprefs table and Improbable Island core's `lib/cityprefs.php`. Not suitable for a live server.

## What it does
- **Village:** adds **Journey** to the gate nav (and hides worldmapen's Journey link). Leaving puts the outpost's map coordinates (city pref `worldXYZ`) into the player's `location` field and shows a random gate message.
- **Travel page:** lists cities on the current hex (enter links), offers moves in the six hex directions that are not impassable (`X`), shows the terrain image of the current hex, and fires `worldmapwn-travel`. Superusers get instant-travel links to every city and the `worldmapwn-travel-superuser` hook.
- **World Map page:** draws the whole hex map from tile images with the player's position marked.
- **Gypsy:** "Ask about World Map" in the gypsy tent, but the links point to worldmapen.
- **Install:** creates the `hexprefs` table, copies existing worldmapen city coordinates into worldmapwn city prefs, and installs eleven "Travelling - …" Stamina actions (Flat 5000/2500 up to Frozen and Deep Water 25000/7500, plus Flying).
- No monsters, events or Stamina charges on movement are implemented yet.

## Settings
| Setting | Description | Default |
|---|---|---|
| viewRadius | How many squares a player can see while travelling (0–10) | 2 |
| worldmapAcquire | Can the world map be purchased? | 1 |
| worldmapCostGold | Cost of the world map in gold | 10000 |
| showcompass | Show images/compass.png? | 0 |
| compasspoints | 8-point compass? | 0 |
| showforestnav | Show the forest link in the village? | 0 |
| wmspecialchance | Chance for a special during travel | 7 |
| randevent | Random event type (do not edit) | forest |
| randchance | Percent chance of a travel module instead of forest (5–100) | |
| LeaveGates1 … LeaveGates5 | Gate messages | (texts) |
| roadbonus | Stamina cost multiplier for road travel | 0.75 |
| maps | Array of map files and settings | array |
| wraptype | Map edge wrap (0 none, 1 east-west, 2 north-south, 3 both; not implemented) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| worldXYZ | World map X,Y,Z | 0,0,0 |
| canedit | Can edit the map | 0 |
| lastCity | Where the player last left from | |
| worldmapbuy | Bought the map | 0 |
| encounterchance | Encounter chance as a percent of normal | 100 |
| fuel | Reduced-cost moves left from the mount | 0 |
| canfly | Can cross unwalkable terrain | 0 |
| user_blindoutput | Screen-reader text about the map location (beta) | 0 |

City preferences (`prefs-city`): `worldXYZ` – location of the city, default `1,1,1`.

## Hooks
- `village` – adds the Journey link.
- `footer-gypsy`, `iitems_eboy_gypsy` – "Ask about World Map" link.
- `superuser` – "Map file configuration" link (to `op=config`, which does not exist; the admin page is `op=admin` and is empty).
- `mundanenav`, `changesetting`, `newday`, `items-returnlinks` – registered, but no handler file exists; the module only logs a debug message.

## Database & files
- Creates table `hexprefs` (hexid, hexcoord, module, hexdesc, hexcode).
- `worldmapwn/run.php` and `run/` – travel, direction, map and image pages; `dohook/` – hook files; `lib/` – city lookup, map reader, terrain helpers; `lib/stamina.php` and `lib/hexprefs.php` are not included anywhere.
- `config/terrain.php` – Wesnoth terrain codes mapped to images and Stamina action types; `config/terrain.cfg` and `terrain-graphics.cfg` – original Wesnoth config files.
- `maps/default`, `maps/improbableisland`, `maps/summer` – Wesnoth-format maps; the code always loads `improbableisland`.
- `images/` – about 3,500 Wesnoth terrain tiles. `COPYRIGHT.txt` says the PHP is CC BY-NC-SA and the images, config and map files are GPL from Battle for Wesnoth. `months.txt` is a design note; `text.php` is a test file.

## Notes
- `worldmapwn_map_array()` calls `fgets()` on the file path instead of the open handle, so the map never loads (and PHP 8 throws a TypeError). Travel and the map page cannot work until this is fixed.
- The travel and map pages use `$terrainsinfo` and `$currentloc` without setting them, so image paths come out empty.
- The north-west and south-west moves add 1 to X instead of subtracting it.
- `worldmapwn_surround()` has `if ($location=false)` (assignment), and returns an undefined `$surround` when no map is found.
- The player's map coordinates are stored in `$session['user']['location']`, which other modules expect to hold a town name.
- `op=continue` reads an undefined `$house` variable.
- `lib/stamina.php` defines its own `process_action()`; if it were ever included alongside the core Stamina library it would cause a fatal redeclaration error.
