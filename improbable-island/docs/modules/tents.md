# Tents

`improbable-island/modules/tents.php` · **Category:** Player-Owned Structures · **Version:** 2009-08-09 · **Author:** Dan Hall
**Requires:** None declared (needs worldmapen)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished start on player-placed tents on the world map. It creates a `structures` table but does nothing for players; the code that would show tents is commented out or empty.

## What it does
- On each world map step it queries `structures` for the player's location and loops over the results without doing anything.
- The run page shows "There's a tent here!" with a commentary area named `worldmap<xyz>` and a link back to the map, but nothing links to it.

## Settings
| Setting | Description | Default |
|---|---|---|
| buycost | Cost in donation points to buy the Tent item | 100 |
| feedcost | Cost in donation points to buy a can of Glop | 2 |

Neither setting is used.

## Player preferences
None.

## Hooks
- `worldnav` – runs the (broken) structures query.
- `newday`, `lodge`, `pointsdesc` – registered but not handled.

## Database & files
- Creates table `structures` (id, owner, type, location).

## Notes
- The `worldnav` query selects a `data` column that the table does not have, and puts the location string (`x,y,z`) into SQL unquoted, so it fails with a SQL error on every map step.
- Not worth enabling as is.
