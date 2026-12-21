# Find Donation Points

`finddp.php` · **Category:** Forest Specials · **Version:** 2.1.0 · **Author:** Daniel Kalchev

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-screen forest event with no choices: the player finds 1 to `maxpoints` donation (Lodge) points, added to their
`donation` total and noted in the debug log. There is no cost, so it is still a free-points giveaway, but a player can
find at most `dkcap` points per dragon kill (25 by default); once they reach that, the event is no longer offered until
their next dragon kill. Consider the effect on the Hunter's Lodge economy before enabling it.

## Installing on Resurrection
1. Unzip `finddp.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `finddp.php` in
   `modules/` and this README in `docs/finddp/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `finddp` 2.1.0 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'finddp'` to `resurrection_bundled_modules()` and
   `'finddp' => '2.1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| maxpoints | int | How many points can the player find? | 10 |
| dkcap | int | Most points a player can find per dragon kill (0 = no limit) | 25 |

## Player preferences
| Preference | Type | Description | Default |
|---|---|---|---|
| found | int | Points found since the last dragon kill (reset at each dragon kill) | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/finddp/finddp.zip>). Nothing else changed from the tested 2.0.
- Version 2.1.0 adds a cap on the free points, since the event had no limit and no cost. The new setting `dkcap`
  (default 25, 0 = no limit) is the most points a player can find per dragon kill. The new preference `found` counts
  what the player has found since the last dragon kill and is reset by the `dragonkill` hook. The new `collect-events`
  hook gives the event the chance 0 once `found` has reached `dkcap` (the event is registered with the plain chance
  `"return 100;"`, because Resurrection accepts only a plain event chance), and a find is cut down so it never takes the
  player over the cap. Nothing else changed from 2.0.1.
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
