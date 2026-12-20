# Find Donation Points

`finddp.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Daniel Kalchev

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-screen forest event with no choices: the player finds 1 to `maxpoints` donation (Lodge) points, added to their
`donation` total and noted in the debug log. There is no cost or limit, so it is a free-points giveaway; consider the
effect on the Hunter's Lodge economy before enabling it.

## Installing on Resurrection
1. Copy `finddp.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `finddp` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'finddp'` to `resurrection_bundled_modules()` and
   `'finddp' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| maxpoints | int | How many points can the player find? | 10 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/finddp/finddp.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- `maxpoints` is read as an integer (an empty value made `e_rand()` throw on PHP 8), and the points found are cast to
  an integer.
- **Behaviour fix (debug log only):** `debuglog("found %s donation points in the dirt", $found)` passed the number as
  the log's *target account*, so the log read "found %s ..." against a wrong account id. It now writes
  "found N donation points in the dirt" with no target. Gameplay is unchanged.

## Limits on Resurrection
- The `travel` event (chance 20) never fires: it belongs to the Cities module, which Resurrection does not have. The
  registration is kept because it is harmless; only the forest event runs.
- Adds to the lifetime `donation` total, not just spendable points, so it also affects anything keyed on total
  donations (as in the original).

## Original
The unconverted module and its documentation: [`classic-lotgd/finddp.php`](../../classic-lotgd/finddp.php),
[`docs/modules/finddp.md`](../../docs/modules/finddp.md).
