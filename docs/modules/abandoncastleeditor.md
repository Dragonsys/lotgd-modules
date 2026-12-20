# Abandoned Castle Maze Editor

`classic-lotgd/abandoncastleeditor.php` · **Category:** Administrative · **Version:** 1.0.0 · **Author:** Shinobi Legends
**Requires:** None (declared), but needs the Shinobi Legends version of the Abandoned Castle module's files (see Notes)
**Source:** NB-Core/modules (general)

## Summary
A browser-based editor for drawing Abandoned Castle maze layouts and saving them as text files on the server. It only works alongside the newer Shinobi Legends Abandoned Castle module, whose support files are not in this repo.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: it is the editor for the unfinished `abandoncastle` maze stub.

## What it does
- **Grotto:** staff with the Edit Users flag *and* the module's `allowed` preference set see "Abandoned Castle Maze Editor" under "Editors". Anyone else who opens the module page is redirected to the Grotto.
- **Main page:** a short text, a "New Maze" link, and a "Maze Grid Template" link to `modules/abandoncastle/mazegrid.xls` for designing on paper/spreadsheet.
- **New Maze:** shows a palette of tiles (passages, traps, special) and an 11 x 13 grid (north at the top). The admin picks a tile and clicks a room (or uses arrow keys and Enter); Delete empties a room. Buttons: "Fill empty rooms", "Clear", "Export" (shows the layout text), and "Save to file" with a title (max 32 characters). The grid is accessible (buttons with spoken names, a status line instead of alert boxes).
- **Save:** an AJAX POST to `op=save`. The server rebuilds the layout from allowed tile letters only (unknown letters become solid rock), refuses it unless it has exactly 143 rooms and a passage tile on the entrance room (F1), and writes `modules/abandoncastle/custom/maze_<title>_<timestamp>.txt` with author and title comment lines. The title used in the filename is reduced to letters, digits, `-` and `_`.
- The saved files are not loaded by this module; using them in the game is up to the Abandoned Castle module.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allowed | User may access Abandoned Castle Maze Editor | 0 |

## Hooks
- `superuser`: adds the editor link for permitted staff.

## Database & files
- No tables.
- Needs `modules/abandoncastle/src/Tiles.php` (class `Shinobi\Modules\AbandonCastle\Tiles`), `modules/abandoncastle/editor.js`, `modules/abandoncastle/abandoncastle.css` and `modules/abandoncastle/mazegrid.xls`.
- Writes into `modules/abandoncastle/custom/` (created with mode 0755 if missing); the web server needs write access there.
- Uses `Lotgd\Security\Csrf` for the save token when the core has it.

## Notes
- **Missing dependency:** the repo's `modules/abandoncastle/` belongs to the older DragonPrime Abandoned Castle 2.13 (only images and a readme). None of the files listed above exist, so "New Maze" and saving fail with a fatal error here. This module is only usable with the Shinobi Legends Abandoned Castle.
- Sets `override_forced_nav` so the AJAX save works; the run function re-checks the staff flag and pref first, and the save checks the CSRF token. On a core without `Lotgd\Security\Csrf` (an older +nb core or any DragonPrime core) the save only checks that it is a POST, so there is no CSRF protection there.
- The raw title (only `strip_tags`'d) is written into the file's `//title:` comment line; a title containing a line break could add extra lines to the saved file.
- The help link in the page text points to `mazegrid.xls` relative to the game root, not to `modules/abandoncastle/mazegrid.xls` like the nav link.
- Uses PHP 7.4+ syntax (arrow functions, typed parameters).
