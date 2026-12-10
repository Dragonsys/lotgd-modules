# Topiary

`topiary.php` · **Category:** Gardens · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Flavour only: adds "the Topiary" under "View" in the Gardens. The page describes hedges trimmed into six configurable
shapes and two people who wave hello, with a Continue link back to the Gardens. No game effects.

## Installing on Resurrection
1. Copy `topiary.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `topiary` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'topiary'` to `resurrection_bundled_modules()` and
   `'topiary' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| top1 | Shape of topiary 1 | a round ball |
| top2 | Shape of topiary 2 | a Horse |
| top3 | Shape of topiary 3 | Lion |
| top4 | Shape of topiary 4 | Rhino |
| top5 | Shape of topiary 5 | Elephant |
| top6 | Shape of topiary 6 | Dragon |
| female | Name of female seen in Garden | Violet |
| male | Name of male seen in Garden | Cedrik |

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/topiary/topiary.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/topiary.php`](../../modules/topiary.php),
[`docs/modules/topiary.md`](../../docs/modules/topiary.md).
