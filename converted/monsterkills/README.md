# Keep Track of Monster Kills

`monsterkills.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Sixf00t4

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Counts each player's forest monster kills and adds a "Most Monster Kills" page to the Hall of Fame (under "Warrior
Rankings") that lists the players with the most. By default the count starts again from 0 when a player kills the
dragon; the admin can keep it instead.

## Installing on Resurrection
1. Copy `monsterkills.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `monsterkills` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'monsterkills'` to `resurrection_bundled_modules()` and
   `'monsterkills' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Meaning | Default |
|---|---|---|
| `reset` | Reset the count on a dragon kill | Yes |
| `list` | How many are shown in the Hall of Fame | 25 |

Player preference: `kills` (the current count).

## Changes from the original
- Version raised from 20070207 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/monsterkills/monsterkills.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **Info array.** `"vertxtloc">"..."` used `>` for `=>` (the doc's Notes), which stored a harmless boolean; the line is
  now a comment (the version-check address is not used on Resurrection).
- **Kill count.** The battle type is read with a default (`$args['type'] ?? ''`), and the count is incremented for the
  named module. The hook fires once for each monster defeated in a won forest fight, so a fight with several monsters
  counts each of them once; a training fight, a player fight, a lost fight or a run counts nothing.
- **Hall of Fame page.** The list size was written into the SQL text; it is now a bound `LIMIT ?` (at least 1). The
  page now declares `global $session`, so the current player's own row is highlighted (the doc's Notes: it was never
  highlighted). Rows are read until the result ends, ties are ordered by account number, the table uses
  `resurrection_presentation('grid-fit')`, the header texts are escaped, and the page loads `lib/villagenav.php` itself.
  The `\$` in the heading's colour code is written escaped, as the game's own pages write it.

## Limits on Resurrection
- As in the original, the list does not hide staff or locked accounts.

## Original
The unconverted module and its documentation: [`modules/monsterkills.php`](../../modules/monsterkills.php),
[`docs/modules/monsterkills.md`](../../docs/modules/monsterkills.md).
