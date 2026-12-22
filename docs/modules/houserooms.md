# House Rooms

`classic-lotgd/houserooms.php` · **Category:** House System · **Version:** 2.56 · **Author:** Rowne-Wuff Mastaile/Lonny Luberts
**Requires:** None (used with the `house` module)
**Source:** housepack-098.zip from dragonprime-reborn.ca

## Summary
The framework of the "house pack": adds Bedroom, Bathroom, Kitchen, Lounge, Cellar and Garden rooms to houses of the House System. The room contents come from the add-on modules (housebathroom, housebedroomvault, housekitchen, houseloungekeys, housecellar); this module provides the navigation, an empty-room fallback and a garden chat area.

## Resurrection compatibility
**Not planned for conversion.** This is the framework for the House System's add-ons, and I decided not to convert the House System or any of them. The best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)).

## What it does
- Inside a house (`runmodule.php?module=house...&id=N`) it adds a "Rooms" nav section with each room whose navs pref is on and whose build rank is reached, plus "Building Status" if any room has a build rank.
- **Room pages:** each shows the room title and either the add-on's content (via `<room>contents` hooks) or "spartan and there's simply nothing here". 
- **Garden:** a roleplay commentary area per house (section `housegardens<id>`).
- **Building Status:** a flyer from the building company listing each room as owned, "House Rank: N (with M to go)" or not available.
- **Where can I go?** box (`gobacknav` hook, called by the room pages and add-ons): connects Bedroom↔Bathroom and Lounge↔Kitchen, Main Hall, and a way back to the residential quarter and village.
- A room with build rank 0 is always available; otherwise it unlocks when the house size reaches the rank.

## Settings
| Setting | Description | Default |
|---|---|---|
| bedbuild | House size at which the bedroom is built (label wrongly says "Bathroom"); 0 = always | 0 |
| bathbuild | House size for the bathroom (label wrongly says "Bedroom"); 0 = always | 0 |
| kitchbuild | House size for the kitchen | 0 |
| loungebuild | House size for the lounge | 0 |
| cellarbuild | House size for the cellar | 0 |
| gardenbuild | House size for the garden | 0 |
| buildingco | Name of the building company | MusteliCo Mercantilics - Copious Condo ConstructiCo Division |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bedroomfull / bedroomnavs | Bedroom has contents / navs enabled (automatic) | 0 |
| bathroomfull / bathroomnavs | Bathroom | 0 |
| kitchenfull / kitchennavs | Kitchen | 0 |
| loungefull / loungenavs | Lounge | 0 |
| cellarfull / cellarnavs | Cellar | 0 |
| gardenfull / gardennavs | Garden | 0 |

## Hooks
- `houseroomsvariables` – registered, no handler.
- `houseroomshook` (fired by the house module) – Rooms navs.
- `gobacknav` – "Where can I go?" box and exits.

Hooks it provides: `roomsdefines`, `bedroomcontents`, `bathroomcontents`, `kitchencontents`, `loungecontents`, `cellarcontents`, `houseroomsaddnavs`, `houseroomswherecan`, `houseroomsnavdescs`, `houseroomsinroomsaddnavs`.

## Database & files
No tables. Uses the house module's `housesize` pref and the commentary table. `modules/housebathroom/notes.txt` holds the house pack's version history; `house.txt` points to the House System download.

## Notes
- Room availability and contents are decided by the **visitor's** own prefs and own house size, not the owner's, so a key holder sees rooms based on their own house.
- Whenever the house hook runs and the player's house size is greater than a room's build rank, that room's navs and contents prefs are switched on, even if no add-on for it is installed (it then shows the empty-room text).
- The `bedbuild` / `bathbuild` labels are swapped.
