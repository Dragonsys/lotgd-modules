# Castle Dwellings

`classic-lotgd/dwcastles.php` · **Category:** Dwellings · **Version:** 20060210 · **Author:** Sixf00t4
**Requires:** dwellings 20060105
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
Adds castles as an expensive, high-DK dwelling type for the Dwellings system.

## What it does
- On install, registers `dwcastles` in the `dwellingtypes` table and stores its type id.
- In each hamlet where the city pref `showdwcastles` is on, adds a line about castles on the hills and, if the city limits allow and the player has at least `dkreq` (default 15) DKs, an "Establish a Castle" link that starts the normal Dwellings purchase.
- Adds a "Castles" filter to the Dwellings Registry.
- Purchase, building, keys, sleeping and coffers are handled by the Dwellings core using the settings below (default 100,000 gold, 100 gems and 35 turns to build).

## Settings
| Setting | Description | Default |
|---|---|---|
| dwname | Display name | castle |
| dwnameplural | Plural display name | castles |
| globallimit | How many allowed globally (0 = unlimited) | 0 |
| goldcost | Cost in gold | 100000 |
| gemcost | Cost in gems | 100 |
| turncost | Turns to build | 35 |
| maxkeys | Max keys per castle | 15 |
| ownersleep | Enable sleeping for owner | No |
| othersleep | Enable sleeping for others | No |
| maxsleep | Max sleepers | 8 |
| dkreq | DKs before this type is visible | 15 |
| typeid | Type number in the db (view only) | 0 |
| enablecof | Enable coffers | Yes |
| maxgold | Max gold stored (0 disables) | 50000 |
| maxgems | Max gems stored (0 disables) | 25 |
| goldxfer | Gold limit per coffer transaction (per level) | 800 |
| gemsxfer | Gem limit per coffer transaction | 2 |

## Player preferences
None. City prefs (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| showdwcastles | Allow castles here | Yes |
| loclimitdwcastles | Total castles allowed here (0 = unlimited) | 0 |
| userloclimitdwcastles | Castles per person here (0 = unlimited) | 1 |

## Hooks
- `dwellings` – hamlet text and "Establish" link.
- `dwellings-list-type` – registry filter link.

## Database & files
Inserts/deletes its row in `dwellingtypes`.

## Notes
Uninstall removes the type row but leaves existing castle dwellings in the `dwellings` table.
