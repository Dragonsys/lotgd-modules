# Find Lodge Coupons

`findlodgecoupons.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** umk, based on Find Gold by Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A random village event. With an 80% chance someone hands the player fliers that turn out to be lodge coupons worth
between `minlcoupons` and `maxlcoupons` donation points (default 10–50), logged in the debug log; otherwise the fliers
have run out and nothing happens. There is no daily limit. The points are added to the player's lifetime `donation`
total, like the finddp module.

## Installing on Resurrection
1. Unzip `findlodgecoupons.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `findlodgecoupons.php` in `modules/` and this README in `docs/findlodgecoupons/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `findlodgecoupons` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'findlodgecoupons'` to
   `resurrection_bundled_modules()` and `'findlodgecoupons' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| minlcoupons | Minimum lodge points to find (range 0–100) | 10 |
| maxlcoupons | Maximum lodge points to find (range 20–150) | 50 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findlodgecoupons/findlodgecoupons.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The two settings are cast to integers before `e_rand()` (an empty setting would be a TypeError in `round()` on
  PHP 8), and the result is cast to an integer (`e_rand()` returns a float when min equals max), so the `donation`
  column always gets a whole number.

## Limits on Resurrection
- None known. Like the original, the event fires in the village (chance 25) with no confirmation step.

## Original
The unconverted module and its documentation: [`classic-lotgd/findlodgecoupons.php`](../../classic-lotgd/findlodgecoupons.php),
[`docs/modules/findlodgecoupons.md`](../../docs/modules/findlodgecoupons.md).
