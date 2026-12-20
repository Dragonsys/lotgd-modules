# World Map

`classic-lotgd/worldmap.php` · **Category:** Map · **Version:** 1.6g · **Author:** Aes
**Requires:** cities (checked at install)
**Source:** worldmap.zip from dragonprime-reborn.ca

## Summary
Replaces the `cities` module's direct travel with a grid world map: players leave a city gate and walk square by square across terrain (plains, forest, river, ocean, desert, swamp, mountains), spending travel points and risking monster fights, until they reach another city. Includes an admin map/terrain editor, a purchasable map, and PvP against players camping in the wilderness.

## What it does
- **Village**: hides the `cities` travel link and adds "Journey" under the gate nav. Leaving puts the player at their city's coordinates with a random gate message.
- **Moving**: North/East/South/West (and diagonals if `compasspoints` is on) while the player has free travels left (`cities` travels plus `extraTravels`, default 10). Each step costs the destination terrain's movement cost (plains/forest/river 1, desert/swamp 2, mountains 3, ocean 5) and rolls a monster encounter with that terrain's chance (plains, river, ocean, mountains 20%; forest, desert, swamp 85%). The monster is a random creature of the player's level (or a doppelganger if none exist); victory/defeat use the normal forest outcomes. On defeat the body is returned to the last city. Running away works 2 in 5 times and costs a travel.
- **Arriving** on a city square: "Enter <city>" and a Healer's Hut link that returns to the map.
- **Camping**: outside cities the player can "Set up camp" (logs out and wakes on the map at next login); other players at the same square who are offline can be attacked (normal PvP rules).
- **World map**: bought from the gypsy for `worldmapCostGold` (default 1800) if `worldmapAcquire` is on; shows the whole grid, the player's position, city abbreviations, terrain key and a clickable compass. A small map around the player is shown on each step if `smallmap` is on.
- **Superusers**: "Safe" moves without encounters (SU_EDIT_USERS), a New Day link (SU_INFINITE_DAYS), and the **World Map Editor** in the Grotto (SU_EDIT_USERS or the `canedit` pref): randomly place cities, place them manually by X/Y, or click cells to set terrain types.
- **Install files**: `modules/worldmap/compass.gif` must be copied to the game's `images/` folder, and `modules/worldmap/healer.php` is a modified core `healer.php` (supports a `return` link back to the map) meant to replace the game root `healer.php`.
- The map must be initialised by an admin opening the editor once; until then players see "A rip in the fabric of space and time".

## Settings
| Setting | Description | Default |
|---|---|---|
| worldmapsizeX / worldmapsizeY | World width / length | 5 / 5 |
| extraTravels | Additional travels per day | 10 |
| viewRadius | How far a player can see while travelling | 5 |
| worldmapAcquire | Can the world map be purchased | 1 |
| worldmapCostGold | World map price | 1800 |
| enableTerrains | Enable terrains | 1 |
| compasspoints | 8-point compass | 0 |
| smallmap | Show small map | 1 |
| colorUserLoc, colorPlains, colorForest, colorRiver, colorOcean, colorDesert, colorSwamp, colorMount | Map colours | #FF9900, #008800, #005500, #0000CC, #000066, #DDDD33, #669900, #999999 |
| nBoundary / eBoundary / sBoundary / wBoundary | Map-edge messages | flavour texts |
| LeaveGates1–5 | Messages when leaving the gates | flavour texts |
| encounterPlains/Forest/River/Ocean/Desert/Swamp/Mount | Encounter chance per terrain (%) | 20/85/20/20/85/85/20 |
| moveCostPlains/Forest/River/Ocean/Desert/Swamp/Mount | Movement cost per terrain | 1/1/1/5/2/2/3 |

Hidden settings: `<city>X/Y/Z` city coordinates, `Terrain-x,y,z` per cell, `worldmapInstalled`, `worldmapTerrain`.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| worldXYZ | Map position X,Y,Z | 0,0,0 |
| canedit | User may edit the map | 0 |
| lastCity | City the player last left | (empty) |

`worldmapbuy` (map purchased) is used but not declared.

## Hooks
- `village`: blocks cities travel, adds Journey.
- `villagenav`, `mundanenav`: "Return to the World" when located in the World.
- `superuser`: World Map Editor link.
- `pvpcount`: wilderness camper count text.
- `footer-gypsy`: buy-map link.
- `count-travels`: adds `extraTravels`.
- `changesetting`: moves city coordinates when the village name changes.

Provides the `worldnav` hook on the map page.

## Database & files
No own tables; terrain is stored as one module setting per cell. Bundled `modules/worldmap/compass.gif` and `modules/worldmap/healer.php` (see install files above).

## Notes
- The gate message reads `leaveGates$num` but the settings are named `LeaveGates1–5`; module settings are looked up case-sensitively in PHP, so the message is blank.
- The `changesetting` handler updates a non-existent `lastCity` column in `module_userprefs`, so that SQL fails.
- The terrain editor builds an INSERT from all `$_POST` keys and values unescaped (staff-only, but a stray quote breaks it); uses `each()` (removed in PHP 8).
- The camper PvP query matches `module_userprefs` rows by value only (no module/setting filter).
- `$op` in the `footer-gypsy` hook is undefined; it works only because an undefined value equals "".
