# Garden Bench

`gardenbench.php` · **Category:** Gardens · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A flavour-only place in the gardens: "Sit on a bench" under "View" shows one random scene. Usually you sit and watch
something (boredom, a bee, children chasing a puppy, a butterfly; 20% each); otherwise you decide not to sit, because
monsters still roam the forest (10%) or because of bird droppings (10%). "Continue" returns to the gardens. No costs,
rewards or limits.

## Installing on Resurrection
1. Copy `gardenbench.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gardenbench` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gardenbench'` to `resurrection_bundled_modules()` and
   `'gardenbench' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gardenbench/gardenbench.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- Nothing else needed changing: the page only shows text, so it stays a plain GET page.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/gardenbench.php`](../../modules/gardenbench.php),
[`docs/modules/gardenbench.md`](../../docs/modules/gardenbench.md).
