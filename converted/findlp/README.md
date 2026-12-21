# Find Lodge Points

`findlp.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** umk, based on Find Gold by Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with no choices: the player finds a coupon for the Hunter's Lodge. 80% of the time it is worth
between `minlpoints` and `maxlpoints` donation points (added to `donation` and logged in the debug log); otherwise
it is torn in half and nothing happens.

## Installing on Resurrection
1. Unzip `findlp.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `findlp.php` in
   `modules/` and this README in `docs/findlp/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `findlp` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'findlp'` to `resurrection_bundled_modules()` and
   `'findlp' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| minlpoints | range 0–100 | Minimum lodge points to find | 10 |
| maxlpoints | range 20–150 | Maximum lodge points to find | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findlp/findlp.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- The settings are read as integers (an empty value made `e_rand()` throw on PHP 8), and the points found are cast
  to an integer.

## Limits on Resurrection
- The `travel` event (chance 20) never fires: it belongs to the Cities module, which Resurrection does not have. The
  registration is kept because it is harmless; only the forest event runs.
- Adds to the lifetime `donation` total; with a forest weight of 100 it can hand out many Lodge points (as in the
  original).

## Original
The unconverted module and its documentation: [`classic-lotgd/findlp.php`](../../classic-lotgd/findlp.php),
[`docs/modules/findlp.md`](../../docs/modules/findlp.md).
