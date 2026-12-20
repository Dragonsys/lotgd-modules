# Most Populated Cities

`classic-lotgd/popcities.php` · **Category:** General · **Version:** 20050909 · **Author:** Sixf00t4
**Requires:** cities 1.0
**Source:** popcities.zip from dragonprime-reborn.ca

## Summary
Adds a Hall of Fame page ranking the villages by how many players have them as home city.

## Resurrection compatibility
**Not planned for conversion.** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- **Hall of Fame** nav "Cities > Most Populated": table of rank, city and number of players (from the cities module's `homecity` pref).

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-hof`: nav.

## Database & files
One grouped query on `module_userprefs`.

## Notes
- The file starts with `<?` instead of `<?php`; with `short_open_tag` off it does not load.
- The loop runs to `db_num_rows - 1`, so the least populated city is never shown.
- The author field contains an HTML link.
