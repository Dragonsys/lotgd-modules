# Maze Editor

`improbable-island/modules/mazeedit.php` · **Category:** PQcomp · **Version:** 1.42 · **Author:** Lonny Luberts
**Requires:** None (meant for use with abandoncastle)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A visual editor for designing mazes for Lonny Luberts' Abandoned Castle module. Selected players draw an 11x13 maze tile by tile and get PHP code to paste into `abandoncastle.php`. This is the standard community module as shipped with Improbable Island (V1.42 with spelling changes by DaveS); it needs no Improbable Island code, but it has PHP 7/8 problems.

## What it does
- Players with the `canedit` pref (set by an admin in the user editor) get **Other > Maze Editor** in the village.
- The editor shows a 143-cell grid (11 wide x 13 high) of tile images; clicking a cell shows the tiles allowed for that position (walls/passages, exit, pit/flood/crush/slice traps), and clicking a tile stores it in the `mazeedit` pref. Cell 5 is the fixed entrance position.
- **Clear Maze** (with confirmation) wipes the grid.
- **Generate Maze Code** asks for a maze name and outputs a `case 100:` block with author, title and `$maze = array(...)` for an admin to paste into the Abandoned Castle code.
- The page shows a credit link to pqcomp.com.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| canedit | User can edit a maze | 0 |
| mazeedit | Maze being edited (comma-separated tile codes) | (empty) |

## Hooks
- `village` – Maze Editor nav for permitted users.

## Database & files
No tables. Uses the abandoncastle tile images from `./images/` (`amaze.gif` .. `zmaze.gif`, `xmaze.gif`, `mazeflash.gif`); in the main collection these ship in `modules/abandoncastle/images/` and must be copied to the game's `images/` folder.

## Notes
- **PHP compatibility:** the maze name is read from `$HTTP_POST_VARS` (removed in PHP 5.4), so the generated title is always empty on modern PHP. `implode($maze, ",")` uses the reversed argument order, which is an error on PHP 8.
- The cell to edit (`op`) and tile (`piece`) come from links; any value is stored as offered by the nav, with no server-side check of allowed tiles.
- Only useful together with the abandoncastle module, and the output must be pasted into its source by hand.
