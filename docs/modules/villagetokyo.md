# Village - Tokyo

`classic-lotgd/villagetokyo.php` · **Category:** Städte (Cities) · **Version:** 1.0 · **Author:** Haku
**Requires:** None declared (needs cities)
**Source:** villagetokyo.zip from dragonprime-reborn.ca

## Summary
A German-language extra village for the cities module, called Tokyo by default, with its own village and stable texts. Built from the core city module template.

## What it does
- Adds a city (name from `villagename`, default Tokyo) to the cities module's travel list under "More Dangerous Travel", and a superuser jump link for admins with user-edit rights.
- In Tokyo the village page uses German descriptions, headings and nav section names ("Tokyo's Tore", "Tokyo's Felder", "Jägergasse", "Tokyotaverne", "Infostein"), and its own commentary section `village-villagetokyo`.
- Stables in Tokyo use German texts for a stable keeper named Yueki (name from `stablename`).
- PvP in Tokyo gets German attack and news messages.
- Renaming the city moves all players located there; uninstalling moves them to the capital.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | City name | Tokyo |
| stablename | Stable name | Yueki's Ställe |
| allowtravel | Allow normal travel there | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allow | Player is allowed to travel there | 1 |

## Hooks
- `villagetext`: Tokyo texts and nav names.
- `stabletext`: German stable texts.
- `travel`: travel and superuser links.
- `validlocation`: registers the city.
- `moderate`: commentary section name.
- `changesetting`: moves players when the city is renamed.
- `stablelocs`: stable location name.
- `pvpstart`, `pvpwin`, `pvploss`: German PvP texts and news.

## Database & files
Updates `accounts.location` on rename and uninstall.

## Notes
- Texts are German and stored in Latin-1, so umlauts may display wrongly on UTF-8 servers.
- `validlocation` checks `$arg['all']` (typo), so when travel is not allowed the city is also left out of lists that ask for all locations.
- `villagename` and `stablename` are declared without a field type.
