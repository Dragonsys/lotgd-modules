# World Map (Improbable Island version)

`improbable-island/modules/worldmapen.php` · **Category:** Map · **Version:** 0.9x · **Author:** Originally: AES and Kevin Hatfield, Maintained by Roland Lichti, Stamina and Mount interaction added by Caveman Joe
**Requires:** None declared (needs the cities module or a 2.x core; uses staminasystem)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A grid world map between towns: players leave a town through the gate and walk square by square across terrain to other towns, meeting monsters and events on the way. This is Improbable Island's 0.9x version (Roland Lichti's split-file rewrite plus Dan Hall's changes); the main collection has the older single-file 0.8c `modules/worldmapen.php`. The II version adds Stamina-based travel costs, per-mount encounter rates and fuel, map-square chat, a screen-reader text mode and the `worldnav` hook used by many II modules. It always calls the Stamina library when moving, so it needs Improbable Island's Stamina system, and it links to II's `inventory.php`.

## What it does
- **Village:** **Journey** in the gate nav starts travel from the town's coordinates (settings `<town>X/Y/Z`), with one of five gate messages.
- **Map page:** shows a small map around the player (`viewRadius`, default 2), a key with the current terrain, compass moves N/E/S/W (plus diagonals if `compasspoints` is on) with each move's cost, boundary messages at the edges, a chat area for the current square (`mapchat-x,y,z`), PvP targets camping on the same square, **Set up camp** (logs the player out in the wild; logging back in resumes there), the World Map link if bought, and an Inventory link. Other modules add to the page through `worldnav` and `worldmap_belowmap`.
- **Moving:** charges travel points (via the cities module's `traveltoday` pref) or, with `usestamina` on, the Stamina action for the terrain: Plains, Jungle (Forest), River, Ocean, Beach (Desert), Swamp, Mountains, Snow (costs installed from 5000/2500 up to 25000/7500). The `oloc` parameter stops a double-clicked move from moving twice.
- **Encounters:** chance per terrain (`encounter*` settings, e.g. forest, desert and swamp 85, plains 20), multiplied by the mount's terrain rate and the player's `encounterchance` pref. An encounter can be a travel/forest special event (`wmspecialchance`) or a forest creature of the player's level (a doppelganger if none exist). Losing sends the player back to their last town.
- **Arriving:** stepping onto a town's square offers "Enter <town>" and "Enter Forest".
- **World map:** sold by the gypsy for `worldmapCostGold` (10,000); shows the whole map. With the medals module, viewing it awards "Bearer of the Map".
- **Turns:** optional settings to spend a turn per encounter, block fights at 0 turns, or trade a turn for travel points.
- **Mounts:** daily "fuel" from mount prefs on new day and when a mount is bought.
- **Admin:** **World Map Editor** in the grotto (for `SU_EDIT_USERS` or players with `canedit`): place towns randomly or by hand, and paint terrain. Superusers also get "Go to <town>" links, optional safe manual moves (`manualmove`) and a New Day link on the map.

## Settings
| Setting | Description | Default |
|---|---|---|
| worldmapsizeX / worldmapsizeY | Map width / height | 5 / 5 |
| extraTravels | Extra travels per day | 5 |
| manualmove | Superuser manual movement | 0 |
| viewRadius | Squares visible while travelling (0–10) | 2 |
| worldmapAcquire | World map can be purchased | 1 |
| worldmapCostGold | World map price in gold | 10000 |
| enableTerrains | Enable terrains | 1 |
| showcompass | Show images/compass.png | 0 |
| compasspoints | 8-point compass | 0 |
| showcities | Show cities in the key | 0 |
| smallmap | Show small map | 1 |
| showforestnav | Show the forest link in the village | 0 |
| wmspecialchance | Chance for a special during travel | 7 |
| randevent | Random event type (do not edit) | forest |
| randchance | Percent chance of a travel module instead of forest (5–100) | |
| useturns | Use a turn per monster encounter | 0 |
| allowzeroturns | Allow fights with 0 turns | 1 |
| turntravel | Travel points per traded turn (0 disables) | 0 |
| usestamina | Use the Stamina system instead of travel points | 0 |
| colorUserLoc, colorPlains … colorAir | Map colours | (hex colours) |
| nBoundary, eBoundary, sBoundary, wBoundary | Edge messages | (texts) |
| LeaveGates1 … LeaveGates5 | Gate messages | (texts) |
| encounterPlains … encounterAir | Encounter chance per terrain | 20/85/20/20/85/85/20/20/1/0 |
| moveCostPlains … moveCostAir | Travel point cost per terrain | 1/1/1/5/2/2/3/3/1000/1000 |

Town coordinates (`<town>X/Y/Z`) and the serialized terrain map (`TerrainDefinition`) are also stored as module settings.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| worldXYZ | World map X,Y,Z | 0,0,0 |
| canedit | Can edit the map | 0 |
| lastCity | Town the player last left | |
| worldmapbuy | Bought the map | 0 |
| encounterchance | Encounter chance as a percent of normal | 100 |
| fuel | Reduced-cost moves left from the mount | 0 |
| user_blindoutput | Screen-reader text about the map location (beta) | 0 |

Mount preferences (`prefs-mounts`): `encounterPlains` … `encounterAir`, encounter rate multiplier per terrain, default 1.

## Hooks
- `village` – Journey link.
- `villagenav`, `mundanenav` – return-to-map links while the player is in "World".
- `superuser` – map editor link.
- `pvpcount` – "people camping in the wilderness" text.
- `footer-gypsy` – sells the world map.
- `count-travels` – adds `extraTravels`.
- `changesetting` – moves coordinates when a town is renamed.
- `boughtmount` – registered, but the handler file is named `boughthorse.php`, so it never runs.
- `newday` – refills mount fuel if the mount has daily fuel.
- `items-returnlinks` – return link to the map for the inventory.

Hooks provided: `worldnav`, `worldmap_belowmap`.

## Database & files
- No tables; everything is in module settings and prefs.
- `worldmapen/run.php` (player pages), `editor.php` (admin editor), `lib.php` (map, terrain, navigation, PvP list), `dohook/*.php` (one file per hook).

## Notes
- The `changesetting` handler reads `<old>X` but writes `worldmapen<new>X`, so renaming a town loses its coordinates.
- Fleeing outside PvP only succeeds when `$free` is set, but that variable is no longer defined in `run.php`, so running away never works.
- Merge conflict markers (`<<<<<<< HEAD` etc.) remain in `run.php` as comments.
- `op=destination` sets the player's location from the URL (only a superuser link offers it, so forced navigation is what protects it).
- Many Improbable Island modules depend on it: titans, tents, specificmaplocation, worldmapchat, testservermessage and others.
