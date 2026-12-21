# Farmie Help

`farmiehelp.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Enhas

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Makes the game a little easier for new players. At each new day, characters with no more dragon kills than
`dklimit` (default 0, so before the first kill) get a hidden all-day buff that lowers every enemy's attack and defence
by a set percentage (10% each by default). It works in training fights, and in PvP only if `pvpapply` is on.

## Installing on Resurrection
1. Unzip `farmiehelp.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `farmiehelp.php` in `modules/` and this README in `docs/farmiehelp/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `farmiehelp` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'farmiehelp'` to `resurrection_bundled_modules()` and
   `'farmiehelp' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| dklimit | DK limit for receiving help (range 0–4) | 0 |
| attackpercent | Percent to decrease enemy attack by (range 0–25, step 5) | 10 |
| defensepercent | Percent to decrease enemy defence by (range 0–25, step 5) | 10 |
| pvpapply | Will players also get the help in PvP fights (bool) | 0 |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/farmiehelp/farmiehelp.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- Cast the settings to integers before comparing and dividing, and pass `allowinpvp` as 0 or 1, which Resurrection's
  buff check accepts.
- Added an empty `farmiehelp_run()`, as the other modules have, so a request for the module's page does not call an
  undefined function.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/farmiehelp.php`](../../classic-lotgd/farmiehelp.php),
[`docs/modules/farmiehelp.md`](../../docs/modules/farmiehelp.md).
