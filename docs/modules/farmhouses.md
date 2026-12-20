# Farmhouse Dwellings

`classic-lotgd/farmhouses.php` · **Category:** Dwellings · **Version:** 20060120 · **Author:** Sixf00t4
**Requires:** dwellings 20060105
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
A dwelling type for Sixf00t4's Dwellings system: farmhouses, a mid-priced home with more keys and bigger coffers than the basic types, available from 3 dragon kills.

## What it does
- In each city where the city pref `showfarmhouses` is on (default on), the dwellings hamlet mentions smoke rising from farmhouse chimneys, and players with at least `dkreq` DKs get "Establish a Farmhouse". Building, keys, sleeping, coffers and limits are handled by the `dwellings` core using this module's settings.
- Dwellings list: "Show Only Types → Farmhouses" filter.

## Settings
| Setting | Description | Default |
|---|---|---|
| dwname | Display name (lowercase) | `qfarmhouse |
| dwnameplural | Plural display name | `qfarmhouses |
| globallimit | How many are allowed globally (0 = infinite) | 0 |
| goldcost | Cost in gold | 20000 |
| gemcost | Cost in gems | 10 |
| turncost | Turns to build | 5 |
| maxkeys | Max keys per farmhouse | 8 |
| ownersleep | Enable sleeping for owner | 0 |
| othersleep | Enable sleeping for others | 0 |
| maxsleep | Max number of sleepers | 2 |
| dkreq | DKs before players can see this type | 3 |
| typeid | Type number in the db (view only) | 0 |
| enablecof | Enable coffers | 1 |
| maxgold | Max gold storage (0 disables) | 5000 |
| maxgems | Max gem storage (0 disables) | 8 |
| goldxfer | Gold limit per coffer transaction (per level) | 500 |
| gemsxfer | Gem limit per coffer transaction | 2 |

## Player preferences
None.

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| showfarmhouses | Allow farmhouses here? | 1 |
| loclimitfarmhouses | Total farmhouses allowed here (0 = infinite) | 0 |
| userloclimitfarmhouses | Farmhouses per person here (0 = infinite) | 1 |

## Hooks
- `dwellings` – hamlet text and build link.
- `dwellings-list-type` – list filter.

## Database & files
Adds a row `farmhouses` to the `dwellingtypes` table on install (stores its `typeid`), deletes it on uninstall.

## Notes
- Same structure as the other dwelling type modules (e.g. `faerietrees`), without a race restriction.
