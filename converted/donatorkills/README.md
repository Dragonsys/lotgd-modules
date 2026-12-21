# Donator Kills

`donatorkills.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Maynard Price

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives players donation points for every fight they win. After each battle victory, `pointsperkill` points (default 1)
are added to the player's donation total and the player is told the new total.

## Installing on Resurrection
1. Unzip `donatorkills.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `donatorkills.php` in `modules/` and this README in `docs/donatorkills/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `donatorkills` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'donatorkills'` to `resurrection_bundled_modules()` and
   `'donatorkills' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| pointsperkill | How many points per kill | int | 1 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/donatorkills/donatorkills.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast `pointsperkill` to an integer (a `''` setting is a TypeError in PHP 8 arithmetic).
- The new total is kept at 0 or more with `max(0, ...)`: `donation` is unsigned on strict MariaDB, and a negative
  `pointsperkill` setting could have taken it below 0.

## Limits on Resurrection
- `battle-victory` fires once per defeated foe and in every kind of fight (module fights and PvP too), as in 1.1.2.
- The points go to `donation`, the lifetime total; the "you now have" figure is that total, not points left to spend.

## Original
The unconverted module and its documentation: [`classic-lotgd/donatorkills.php`](../../classic-lotgd/donatorkills.php),
[`docs/modules/donatorkills.md`](../../docs/modules/donatorkills.md).
