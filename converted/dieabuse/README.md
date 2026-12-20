# Resurrection Abuse Protection

`dieabuse.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Michael Tartre

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Stops players from using a resurrection to get a full set of forest fights back. Whenever a living player loads the
village or meets a forest creature, their current forest fights are remembered. On a new day that is a resurrection,
their forest fights are set to that remembered number minus a penalty (default 6), never below 0.

## Installing on Resurrection
1. Unzip `dieabuse.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dieabuse.php` in `modules/` and this README in `docs/dieabuse/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dieabuse` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dieabuse'` to `resurrection_bundled_modules()` and
   `'dieabuse' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| penalty | Penalty in forest fights for a resurrection | 6 |

| Preference | Description | Default |
|---|---|---|
| ff_left | Forest fights the player had when last seen alive | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dieabuse/dieabuse.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The `newday` hook reads `resurrection` with `!empty()` so a missing key cannot raise a warning.
- The saved forest fights and the penalty are read as integers before they are subtracted (`''` in arithmetic is a
  TypeError on PHP 8).
- Removed an unused `httpget("resurrection")` read.

## Limits on Resurrection
- As in the original, the saved value is taken at the start of the fight that killed the player, and turns that other
  modules add in `newday` before this hook runs on a resurrection are overwritten.

## Original
The unconverted module and its documentation: [`classic-lotgd/dieabuse.php`](../../classic-lotgd/dieabuse.php),
[`docs/modules/dieabuse.md`](../../docs/modules/dieabuse.md).
