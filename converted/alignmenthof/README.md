# Alignment for HoF

`alignmenthof.php` · **Category:** General · **Version:** 2.0.1 · **Author:** danbi

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Warriors Alignment" page to the Hall of Fame, under "Warrior Rankings", that ranks players by their Alignment
Core value, highest (most good) first, `pp` players per page with page links. It reads the alignment module's stored
values; it has no settings for the alignment itself.

## Installing on Resurrection
Install and activate the converted Alignment Core (`alignment`) too, or the list stays empty.

1. Copy `alignmenthof.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `alignmenthof` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'alignmenthof'` to `resurrection_bundled_modules()` and
   `'alignmenthof' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| pp | Rows per page | 25 |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/alignmenthof/alignmenthof.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- Both queries use bound parameters (`?` for the module and setting names, and a bound `LIMIT ?,?`); the original
  wrote the page offset and page size into the SQL text. Table names go through `db_prefix()` with table aliases.
- The row count now counts only the `alignment` setting (it counted every pref row of the module; the doc's Notes).
- The page number is read as an integer and never goes below 0 (a negative `page` gave a negative `LIMIT`, a database
  error). `pp` is read as an integer of at least 1 (0 divided by zero in the page links). Page numbers use `intdiv()`.
- The loop stops when there are fewer rows than counted (reading `name` from `false` is a warning, fatal on
  Resurrection).
- The table lost `bgcolor` (refused by the Content Security Policy) and uses `resurrection_presentation('grid-fit')`.
  The header texts are escaped. The "None" row spans all three columns and is printed as text, not as HTML through
  `output_notl(..., true)`.
- `villagenav()` is loaded with `require_once("lib/villagenav.php")`.

## Limits on Resurrection
- No `requires` entry: the page only reads stored rows (without the alignment module it shows "None"), and it hooks
  `footer-hof`, a `footer-*` hook; on Resurrection 1.1.0 a module with requirements loaded on the dragon point page
  stops the new day after a dragon kill.
- A player whose stored value is still 1.1.2's "none" sorts as 0 and shows "none" until the converted alignment module
  repairs it at that player's next new day. A player with no stored row is not listed (as in the original); the
  converted alignment module stores one at each player's first new day after it is installed.
- The heading keeps the original's spelling ("Best Alligned").

## Original
The unconverted module and its documentation: [`modules/alignmenthof.php`](../../modules/alignmenthof.php),
[`docs/modules/alignmenthof.md`](../../docs/modules/alignmenthof.md).
