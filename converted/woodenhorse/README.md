# Wooden Horse

`woodenhorse.php` · **Category:** Gardens · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Flavour only: adds "Wooden Horse" under "View" in the Gardens. Sitting on the horse shows one of three random scenes
(villagers staring, a frowning girl, or two boys waiting their turn) and a "Get off horse" link back. No game effects.

## Installing on Resurrection
1. Copy `woodenhorse.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `woodenhorse` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'woodenhorse'` to `resurrection_bundled_modules()` and
   `'woodenhorse' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/woodenhorse/woodenhorse.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/woodenhorse.php`](../../modules/woodenhorse.php),
[`docs/modules/woodenhorse.md`](../../docs/modules/woodenhorse.md).
