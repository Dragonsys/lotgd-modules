# Top Donators

`topdonators.php` · **Category:** PQcomp · **Version:** 2.0.1 · **Author:** Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Top Donators" link under a "Donators" heading in the Hall of Fame. Its page lists the names (no amounts) of up
to ten players with donation points, highest first, with links back to the Hall of Fame and the village.

## Installing on Resurrection
1. Copy `topdonators.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `topdonators` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'topdonators'` to `resurrection_bundled_modules()` and
   `'topdonators' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.02 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/topdonators/topdonators.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Removed `require_once("common.php");` from the run function (the game has already loaded it).
- With fewer than ten donators the loop read `$row['name']` from `false` (a PHP 8 warning, fatal on Resurrection);
  an empty row now prints an empty name, so the page shows the same blank numbered lines as before.

## Limits on Resurrection
None known. The page still shows who has donated, which some players may consider private.

## Original
The unconverted module and its documentation: [`modules/topdonators.php`](../../modules/topdonators.php),
[`docs/modules/topdonators.md`](../../docs/modules/topdonators.md).
