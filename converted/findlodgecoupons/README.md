# Find Lodge Coupons

`findlodgecoupons.php` · **Category:** Village Specials · **Version:** 2.0 · **Author:** umk, based on Find Gold by Eric Stevens

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A random village event. With an 80% chance someone hands the player fliers that turn out to be lodge coupons worth
between `minlcoupons` and `maxlcoupons` donation points (default 10–50), logged in the debug log; otherwise the fliers
have run out and nothing happens. There is no daily limit. The points are added to the player's lifetime `donation`
total, like the finddp module.

## Installing on Resurrection
1. Copy `findlodgecoupons.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'findlodgecoupons'` to `resurrection_bundled_modules()`
   and `'findlodgecoupons' => '2.0'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php`. A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| minlcoupons | Minimum lodge points to find (range 0–100) | 10 |
| maxlcoupons | Maximum lodge points to find (range 20–150) | 50 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The two settings are cast to integers before `e_rand()` (an empty setting would be a TypeError in `round()` on
  PHP 8), and the result is cast to an integer (`e_rand()` returns a float when min equals max), so the `donation`
  column always gets a whole number.

## Limits on Resurrection
- None known. Like the original, the event fires in the village (chance 25) with no confirmation step.

## Original
The unconverted module and its documentation: [`modules/findlodgecoupons.php`](../../modules/findlodgecoupons.php),
[`docs/modules/findlodgecoupons.md`](../../docs/modules/findlodgecoupons.md).
