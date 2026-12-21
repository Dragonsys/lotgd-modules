# Bio: Last On

`bio_laston.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Chris Vorndran, Idea: Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Last On" line to every character's bio, showing when the player was last on as a relative date (Today,
Yesterday, N days) from the core `relativedate()`.

## Installing on Resurrection
1. Unzip `bio_laston.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `bio_laston.php` in `modules/` and this README in `docs/bio_laston/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `bio_laston` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'bio_laston'` to `resurrection_bundled_modules()` and
   `'bio_laston' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bio_laston/bio_laston.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` (and the stray tab after it).
- Removed the `<br>` from the author text (it is shown escaped); now "Chris Vorndran, `6Idea: `2Robert".
- Reads `laston` from the hook's own arguments (the bio's character, which the `biostat` hook passes), falling
  back to the global `$target` the original used; a missing value shows "Never" instead of a warning.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/bio_laston.php`](../../classic-lotgd/bio_laston.php),
[`docs/modules/bio_laston.md`](../../docs/modules/bio_laston.md).
