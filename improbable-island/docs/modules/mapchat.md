# Map Chat Tents Test

`improbable-island/modules/mapchat.php` · **Category:** Map · **Version:** 2009-08-08 · **Author:** Dan Hall
**Requires:** None declared (needs worldmapen)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished test of "tents": chat areas placed on world-map squares. Only the display part exists; there is no way in the game to place a tent. Needs worldmapen. Not useful as-is.

## What it does
- On the world map, if the player's square matches an entry in the `placedchats` setting (matching x, y and z = 1), the map says "There's a little tent here." and offers **Investigate Tent**.
- The tent page is a commentary area named `worldmap<x,y,z>` with a link back to the map.
- A long design comment describes the intended system (tents bought in the Hunter's Lodge for donation points, tent food, wild tents, tent life/age, sleeping bonus), none of which is implemented.

## Settings
| Setting | Description | Default |
|---|---|---|
| placedchats | World map XYZ co-ords for chat (serialized array, view only) | (empty) |

## Player preferences
None.

## Hooks
- `worldnav` – tent notice and nav.
- `newday` – registered but not handled.

## Database & files
No tables. Commentary sections `worldmap<x,y,z>`.

## Notes
- Needs worldmapen (`worldXYZ` pref and `op=continue`).
- Nothing writes `placedchats`, and it is a view-only setting, so tents can only be added by editing the stored setting directly.
