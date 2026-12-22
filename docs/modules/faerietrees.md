# Faerie Tree Dwellings

`classic-lotgd/faerietrees.php` · **Category:** Dwellings · **Version:** 20060120 · **Author:** Sixf00t4
**Requires:** racefaer 1.11, dwellings 20060105
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
A dwelling type for Sixf00t4's Dwellings system: faerie trees that only characters of the Faerie race can establish and enter. Others can only talk to the occupants through the knot hole.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so I'm not converting it. This dwelling type can only be used by the Faerie race, which cannot exist on Resurrection. The module hard-codes `race == 'Faerie'` (`faerietrees.php:84,94`; it requires `racefaer`), and the core rejects a non-bundled race with "Invalid bundled identity" (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source), so `racefaer` is itself incompatible.

## What it does
- In each city where the city pref `showfaerietrees` is on, the dwellings hamlet mentions faint lights from faerie trees. Faerie players with at least `dkreq` DKs get "Establish a Faerie tree" (build cost, keys, sleeping, coffers and limits are handled by the `dwellings` core using this module's settings).
- Dwellings list: "Show Only Types → Faerie trees" filter.
- Non-Faerie players who try to enter one are redirected to a page saying they can't fit, with the dwelling's commentary so they can talk into the hole.

## Settings
| Setting | Description | Default |
|---|---|---|
| dwname | Display name (lowercase) | `%faerie tree |
| dwnameplural | Plural display name | `%faerie trees |
| globallimit | How many are allowed globally (0 = infinite) | 0 |
| goldcost | Cost in gold | 2500 |
| gemcost | Cost in gems | 5 |
| turncost | Turns to build | 5 |
| maxkeys | Max keys per faerie tree | 3 |
| ownersleep | Enable sleeping for owner | 0 |
| othersleep | Enable sleeping for others | 0 |
| maxsleep | Max number of sleepers | 2 |
| dkreq | DKs before players can see this type | 2 |
| typeid | Type number in the db (view only) | 0 |
| enablecof | Enable coffers | 1 |
| maxgold | Max gold storage (0 disables) | 2500 |
| maxgems | Max gem storage (0 disables) | 5 |
| goldxfer | Gold limit per coffer transaction (per level) | 250 |
| gemsxfer | Gem limit per coffer transaction | 2 |

## Player preferences
None.

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| showfaerietrees | Allow faerie trees here? | 0 |
| loclimitfaerietrees | Total faerie trees allowed here (0 = infinite) | 0 |
| userloclimitfaerietrees | Faerie trees per person here (0 = infinite) | 1 |

## Hooks
- `dwellings` – hamlet text and build link.
- `dwellings-inside` – redirects non-Faeries.
- `dwellings-list-type` – list filter.

## Database & files
Adds a row `faerietrees` to the `dwellingtypes` table on install (stores its `typeid`), deletes it on uninstall. Uses commentary sections `dwellings-<id>`.

## Notes
- The race check is the literal string `Faerie` (from `racefaer`).
- The settings array has an entry with an empty key used for a note; harmless.
