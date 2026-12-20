# Dragon Tracks

`dragontracks.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-screen flavour event in the forest (chance 25): the player finds fresh dragon tracks and fails to follow them.
60% of the time this costs one forest fight, but only if the player has at least two left; otherwise it is text only.

## Installing on Resurrection
1. Copy `dragontracks.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dragontracks` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dragontracks'` to `resurrection_bundled_modules()` and
   `'dragontracks' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dragontracks/dragontracks.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.

## Limits on Resurrection
- None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/dragontracks.php`](../../classic-lotgd/dragontracks.php),
[`docs/modules/dragontracks.md`](../../docs/modules/dragontracks.md).
