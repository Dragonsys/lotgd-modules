# Bio: Last On

`bio_laston.php` · **Category:** General · **Version:** 2.0 · **Author:** Chris Vorndran, Idea: Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds a "Last On" line to every character's bio, showing when the player was last on as a relative date (Today,
Yesterday, N days) from the core `relativedate()`.

## Installing on Resurrection
1. Copy `bio_laston.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'bio_laston'` to `resurrection_bundled_modules()` and
   `'bio_laston' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>` (and the stray tab after it).
- Removed the `<br>` from the author text (it is shown escaped); now "Chris Vorndran, `6Idea: `2Robert".
- Reads `laston` from the hook's own arguments (the bio's character, which the `biostat` hook passes), falling
  back to the global `$target` the original used; a missing value shows "Never" instead of a warning.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/bio_laston.php`](../../modules/bio_laston.php),
[`docs/modules/bio_laston.md`](../../docs/modules/bio_laston.md).
