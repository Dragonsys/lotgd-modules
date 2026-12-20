# Cityhouse Dwellings

`classic-lotgd/dwcityhouses.php` · **Category:** Dwellings · **Version:** 20051221 · **Author:** Nightborn based on Sixf00t4s work
**Requires:** dwellings 20051206 (Sixf00t4)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds "cityhouses" as a dwelling type for the Dwellings system. It is only a type definition; all buying, keys, coffers and sleeping are handled by the dwellings module.

## What it does
- In each city's dwellings area (if the city pref `showdwhouses` is on) it adds the text "Several streets are filled with the cityhouses of the heroes residing here."
- Players with at least `dkreq` dragon kills (default 5) get an "Establish a Cityhouse" link, which goes to the dwellings module's buy flow (`runmodule.php?module=dwellings&op=buy&type=dwcityhouses`).
- Adds a "Show Only Types → Cityhouses" filter to the dwellings list.
- Costs and limits (50,000 gold, 100 gems, 25 turns, 15 keys, coffer limits) are read by the dwellings module from this module's settings.
- On install it registers itself in the `dwellingtypes` table and stores the type id; uninstall removes the row.

## Settings
| Setting | Description | Default |
|---|---|---|
| dwname | Display name for this type | `7cityhouse |
| dwnameplural | Plural display name | `7cityhouses |
| globallimit | How many are allowed globally (0 = infinite) | 0 |
| goldcost | Cost in gold | 50000 |
| gemcost | Cost in gems | 100 |
| turncost | Turns it costs to build | 25 |
| maxkeys | Max keys per cityhouse | 15 |
| ownersleep | Enable sleeping for owner | 0 |
| othersleep | Enable sleeping for others | 0 |
| maxsleep | Max number of sleepers | 5 |
| dkreq | DKs before they can see this type | 5 |
| typeid | Type number in the db (view only) | 0 |
| enablecof | Enable coffers | 1 |
| maxgold | Max gold storage (0 to disable) | 40000 |
| maxgems | Max gem storage (0 to disable) | 0 |
| goldxfer | Gold limit per coffer transaction (per level) | 800 |
| gemsxfer | Gem limit per coffer transaction | 2 |

## Player preferences
City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| showdwhouses | Allow houses here | 1 |
| loclimitdwhouses | Total houses allowed here (0 = infinite) | 0 |
| userloclimitdwhouses | Houses allowed per person here (0 = infinite) | 1 |

## Hooks
- `dwellings`: description text and "Establish" link.
- `dwellings-list-type`: "show only cityhouses" filter link.

## Database & files
Inserts/deletes its row in the dwellings module's `dwellingtypes` table.

## Notes
- The whole file is wrapped in `if ($_GET['op']=="download") { echo source } else { ...functions... }`. On any page whose URL has `op=download` the module's functions are never defined, so loading it there for a hook breaks with "undefined function". The download branch also reads `dwcityhouses.php` relative to the current directory, which normally fails. Removing that wrapper is advisable.
