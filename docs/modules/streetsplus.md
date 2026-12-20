# Streets Plus

`classic-lotgd/streetsplus.php` · **Category:** Streets · **Version:** 1.0 · **Author:** Radioactivebloke, modified by Sigg
**Requires:** None
**Source:** streetsplus.zip from dragonprime-reborn.ca

## Summary
A reworked Streets module: up to five named "city streets" reachable from the village and five "forest streets" reachable from the forest, each with an admin-written description, up to 10 configurable links and its own chat.

## What it does
- Village: a nav section named `cname` (default "Downtown") listing the enabled city streets. Forest: a section named `fname` (default "Town Outskirts") listing enabled forest streets.
- A street page shows its name, description, its links (`<street>text1..10` / `<street>link1..10`) and a commentary area (section `cstreetN` / `fstreetN`), with a return link to village or forest.
- In the village, links configured on any enabled street (city or forest) are hidden with `blocknav()`.
- Before showing a street, the module sets the prefs `seechat`, `seedesc`, `seelinks` to 1 and runs hooks `streetsplusall` and `<c|f><N>street`; other modules can clear these prefs to hide the chat, description or links on that page.
- Superuser grotto: "Streets Plus Configuration" link (SU_EDIT_CONFIG).

## Settings
| Setting | Description | Default |
|---|---|---|
| fname | Name of the area holding the forest streets | Town Outskirts |
| cname | Name of the area holding the city streets | Downtown |
| c1name–c5name | City street names | Main Street, Blades Boulevard, Market Street, Tavern Street, Info Alley |
| c1bool–c5bool | City street enabled? | 1, 0, 0, 0, 0 |
| f1name–f5name | Forest street names | Old Inn Path, Farm Road, High Road, Low Street, Arcadian District |
| f1bool–f5bool | Forest street enabled? | 1, 0, 0, 0, 0 |
| c1text1–c5text10, f1text1–f5text10 | Nav text for each street slot | (empty) |
| c1link1–c5link10, f1link1–f5link10 | Nav URL for each street slot | (empty) |
| c1description–f5description | Street description (textarea) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seechat | Does the user see the default chat? (hidden) | |
| seedesc | Does the user see the description? (hidden) | |
| seelinks | Does the user see the links? (hidden) | |

## Hooks
- `header-village` – blocks street links, adds the city street navs.
- `header-forest` – adds the forest street navs.
- `superuser` – configuration link.

Hooks provided: `streetsplusall`, `c1street`…`c5street`, `f1street`…`f5street`.

## Database & files
No tables. Commentary sections `cstreet1`…`fstreet5`.

## Notes
- `streetsplus_link(f)` / `(c)` and `$op == f` use bare constants: fatal on PHP 8 (string fallback with warnings on PHP 7).
- The description settings are declared as `textarea}` (missing `|`), a malformed setting spec.
- Forest street links are blocked in the village, not in the forest where they would duplicate.
- All 10 link slots are added even when empty.
