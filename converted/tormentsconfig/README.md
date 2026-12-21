# Configure Torments

`tormentsconfig.php` · **Category:** Graveyard · **Version:** 2.0.1 · **Author:** Iori

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Changes how many graveyard torments (grave fights) players get each new day, optionally only within a dragon-kill
range. On each new day, for players with at least `mindk` dragon kills and fewer than `maxdk` (when `maxdk` is set),
it adds `torments` - 10 to the player's grave fights. With the default of 10 nothing changes.

## Installing on Resurrection
1. Unzip `tormentsconfig.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `tormentsconfig.php` in `modules/` and this README in `docs/tormentsconfig/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `tormentsconfig` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'tormentsconfig'` to
   `resurrection_bundled_modules()` and `'tormentsconfig' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| torments | Torments players start with on a new day | int | 10 |
| mindk | Minimum DK required before the effect applies | int | 0 |
| maxdk | DK at which the effect stops (0 = no maximum) | int | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/tormentsconfig/tormentsconfig.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast the three settings to integers before comparing and subtracting (settings are strings).
- The grave-fight count is kept at 0 or more (`gravefights` is unsigned on strict MariaDB; a negative value would stop
  the new day). This matches what 1.1.2 stored on non-strict MySQL.

## Limits on Resurrection
- As in the original, it assumes the game's "grave fights per day" setting is 10: the result is that setting plus
  (`torments` - 10).
- The leftover `debug()` call still prints the new count to staff who have debug output on.

## Original
The unconverted module and its documentation: [`classic-lotgd/tormentsconfig.php`](../../classic-lotgd/tormentsconfig.php),
[`docs/modules/tormentsconfig.md`](../../docs/modules/tormentsconfig.md).
