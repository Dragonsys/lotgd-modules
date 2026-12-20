# World Map

`classic-lotgd/worldmapen.php` · **Category:** Map · **Version:** 0.8c · **Author:** Originally AES, maintained by Kevin Hatfield
**Requires:** cities (checked at install)
**Source:** worldmap08c.zip from dragonprime-reborn.ca

## Summary
A later, extended fork of Aes's World Map (see `worldmap.md`) under the module name `worldmapen`. Same grid-travel system, plus a snow terrain, random forest/travel specials while walking, optional hiding of the village forest link, and superuser teleports. Enable only one of `worldmap` and `worldmapen`.

## What it does
Everything described for `worldmap` (Journey from the village gate, terrain movement costs and encounter chances, camping and wilderness PvP, buying the map from the gypsy, small map, admin map/terrain editor), with these differences:
- **Snow terrain** (colour `colorSnow`, encounter 20%, movement cost 3).
- **Specials while travelling**: when an encounter is rolled, there is first a `wmspecialchance` (default 7) chance of a random special event instead of a monster. The event pool is the `travel` events with `randchance` percent probability, otherwise `forest` events. Events are handled on the map page and return to the map.
- **Forest link**: unless `showforestnav` is on, the village's forest link is blocked; city squares on the map get an "Enter Forest" link instead of the Healer's Hut link.
- **Superusers** (SU_EDIT_USERS): "Go to <city>" teleport links on the map; the "Safe" encounter-free moves appear only if `manualmove` is on.
- Default `worldmapCostGold` is 10000 and `extraTravels` 5.
- The compass image is shown only if `showcompass` is on (expects `images/compass.gif`, not bundled in this archive).
- Must be initialised by an admin opening the World Map Editor once.

## Settings
| Setting | Description | Default |
|---|---|---|
| worldmapsizeX / worldmapsizeY | World width / length | 5 / 5 |
| extraTravels | Additional travels per day | 5 |
| manualmove | Superuser manual (safe) movement | 0 |
| viewRadius | Squares visible while travelling (0–10) | (none) |
| worldmapAcquire | Can the world map be purchased | 1 |
| worldmapCostGold | World map price | 10000 |
| enableTerrains | Enable terrains | 1 |
| showcompass | Show images/compass.gif | 0 |
| compasspoints | 8-point compass | 0 |
| showcities | Show all cities in the key | 0 |
| smallmap | Show small map | 1 |
| showforestnav | Show the forest link in the village | 0 |
| wmspecialchance | Chance of a special during travel | 7 |
| randevent | Current event pool (internal, do not edit) | forest |
| randchance | Percent chance of a travel event instead of a forest event (5–50) | (none) |
| colorUserLoc … colorMount, colorSnow | Map colours | as worldmap, snow #FFFFFF |
| nBoundary / eBoundary / sBoundary / wBoundary | Map-edge messages | flavour texts |
| LeaveGates1–5 | Messages when leaving the gates | flavour texts |
| encounterPlains … encounterMount, encounterSnow | Encounter chance per terrain (%) | 20/85/20/20/85/85/20/20 |
| moveCostPlains … moveCostMount, moveCostSnow | Movement cost per terrain | 1/1/1/5/2/2/3/3 |

Hidden settings: `<city>X/Y/Z`, `Terrain-x,y,z` per cell, `worldmapenInstalled`, `worldmapTerrain`.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| worldXYZ | Map position X,Y,Z | 0,0,0 |
| canedit | User may edit the map | 0 |
| lastCity | City the player last left | (empty) |
| worldmapbuy | Did the user buy the map | 0 |

## Hooks
- `village`: blocks cities travel (and the forest link), adds Journey.
- `villagenav`, `mundanenav`: "Return to the World" when located in the World.
- `superuser`: World Map Editor link.
- `pvpcount`: wilderness camper count text.
- `footer-gypsy`: buy-map link.
- `count-travels`: adds `extraTravels`.
- `changesetting`: handles village renames.

Provides the `worldnav` hook; runs `forest` and `travel` module events.

## Database & files
No own tables; terrain is one module setting per cell.

## Notes
- The current event pool is stored in the global setting `randevent` on every move, so concurrent players overwrite each other's pool choice.
- The `changesetting` handler reads the old coordinates from `<old>X` but writes them to `worldmapen<new>X`, a different key from the one the map reads, so renamed cities lose their position.
- Same inherited issues as `worldmap`: the gate message reads `leaveGates$num` but settings are `LeaveGates1–5` (blank message); the terrain editor builds SQL from raw `$_POST` and uses `each()` (removed in PHP 8); `$op` is undefined in the gypsy hook.
- The superuser "destination" teleport sets the location from the `cname` query value; it relies on forced navigation since only staff get the link.
