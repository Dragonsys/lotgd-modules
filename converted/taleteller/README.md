# Tale Teller

`taleteller.php` · **Category:** Gardens · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Flavour only: adds "Tale Teller" under "View" in the Gardens. Each visit tells one of 14 darkly twisted fairy-tale
summaries at random, with a link back to the Gardens. No game effects. Some tales contain mildly adult jokes.

## Installing on Resurrection
1. Copy `taleteller.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `taleteller` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'taleteller'` to `resurrection_bundled_modules()` and
   `'taleteller' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/taleteller/taleteller.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/taleteller.php`](../../modules/taleteller.php),
[`docs/modules/taleteller.md`](../../docs/modules/taleteller.md).
