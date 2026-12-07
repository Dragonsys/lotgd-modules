# Topiary

`topiary.php` · **Category:** Gardens · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Flavour only: adds "the Topiary" under "View" in the Gardens. The page describes hedges trimmed into six configurable
shapes and two people who wave hello, with a Continue link back to the Gardens. No game effects.

## Installing on Resurrection
1. Copy `topiary.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'topiary'` to `resurrection_bundled_modules()` and
   `'topiary' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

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
- Added the entry guard; dropped the closing `?>`.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/topiary.php`](../../modules/topiary.php),
[`docs/modules/topiary.md`](../../docs/modules/topiary.md).
