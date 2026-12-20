# Raven Swoop

`ravenswoop.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A short forest event with no choices that is always a small setback: a raven swoops at the player, who loses one
charm point, 5% or 25% of their current hitpoints, or one forest turn (each with equal chance).

## Installing on Resurrection
1. Copy `ravenswoop.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `ravenswoop` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'ravenswoop'` to `resurrection_bundled_modules()` and
   `'ravenswoop' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ravenswoop/ravenswoop.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The charm point and the forest turn are taken only if the player has one. Both are unsigned columns: strict
  MariaDB refuses a negative value and the page dies (1.1.2 on non-strict MySQL stored 0).
- The reduced hitpoints are rounded to an integer (they were a float, which 1.1.2's MySQL rounded when saving).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/ravenswoop.php`](../../classic-lotgd/ravenswoop.php),
[`docs/modules/ravenswoop.md`](../../docs/modules/ravenswoop.md).
