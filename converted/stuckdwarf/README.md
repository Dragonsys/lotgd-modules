# Stuck Dwarf

`stuckdwarf.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tiny forest event: a dwarf hangs upside down in a snare and the player shakes his gold out of him. The gain is not
scaled by level: one time in five a random amount between `mingold` and `maxgold`, three times in five exactly
`mingold`, one time in five exactly `maxgold`. The gain is written to the debug log. No choices.

## Installing on Resurrection
1. Unzip `stuckdwarf.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `stuckdwarf.php` in `modules/` and this README in `docs/stuckdwarf/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `stuckdwarf` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'stuckdwarf'` to `resurrection_bundled_modules()` and
   `'stuckdwarf' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 5–55, step 5 | Minimum gold to steal | 25 |
| maxgold | range 50–200, step 10 | Maximum gold to steal | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/stuckdwarf/stuckdwarf.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The `mingold` and `maxgold` settings are read as integers (settings are strings, and a blank one would throw on
  PHP 8), and the random gold is cast to an integer (`e_rand()` can return a float).
- The `maxgold` range now starts at 50 instead of 60, so the original default of 50 fits it (a default must fit its
  type; the settings page would refuse to save 50 under the old range). The default and the payouts are unchanged.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/stuckdwarf.php`](../../classic-lotgd/stuckdwarf.php),
[`docs/modules/stuckdwarf.md`](../../docs/modules/stuckdwarf.md).
