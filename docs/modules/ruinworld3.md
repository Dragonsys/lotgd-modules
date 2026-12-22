# Ruin World 3: The Pyramid

`classic-lotgd/ruinworld3.php` · **Category:** Forest Specials · **Version:** 5.2 · **Author:** DaveS and MaryAnn
**Requires:** None (optional lostruins, metalmine, allprefseditor)
**Source:** ruinworld30.zip from dragonprime-reborn.ca

## Summary
A low-risk, graphical maze forest special (also a Lost Ruins location): the player walks around a pyramid to find the entrance, then explores an inner chamber with an urn and an altar that grants a blessing for an offering.

## What it does
- Forest event with weight `forest` (default 50) for players above `mindk` DKs (default 11, strictly greater) and at least `minlvl`, once per day.
- **Outside:** a 7x7 tile map (images) around the pyramid; the entrance is randomly on one of four sides.
- **Corridor:** a straight passage to the chamber.
- **Chamber** (3x5 map):
  - **Urn:** break it and grab 250–350 gold, 1 gem, or rags.
  - **Altar:** offer 250 gold, 1 gem, or the rags. Results range from nothing, to a "High Blessing" buff (30 rounds, attack and defense x1.1), to 500–700 gold, 2 gems and the buff. Rags give the best odds.
- Leaving goes to the forest, or to the metalmine module if it is active.
- Progress is cleared each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Minimum DKs to find the pyramid | 11 |
| minlvl | Minimum level | 1 |
| forest | Forest encounter chance | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| maze | Current map (view only) | |
| pqtemp | Current location (view only) | |
| allprefs | Serialized state (encountered, enter, return, loc1, loc8, sacrifice, mazeturn) | (empty) |

## Hooks
- `newday`: clears `allprefs`.
- `allprefs`, `allprefnavs`: editor link for superusers.
- Event hook `forest`: `ruinworld3_chance()`.

## Database & files
No tables. Main code `modules/ruinworld3/ruinworld3.php`; map tiles in `modules/ruinworld3/ruinworld3img/`; readme `modules/ruinworld3/readme.txt`.

## Notes
- **PHP 8:** `implode($maze, ",")` uses the old reversed argument order, a fatal error on PHP 8 when any map is built.
- A list of monster ops calls `ruinworld3_fight()`, which does not exist; no link leads there, so it is dead code.
- Moving between tiles is done with `loc` in the URL and redirects, and it depends on the game letting players follow only the links it offered.
