# Configure Torments

`tormentsconfig.php` · **Category:** Graveyard · **Version:** 2.0 · **Author:** Iori

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Changes how many graveyard torments (grave fights) players get each new day, optionally only within a dragon-kill
range. On each new day, for players with at least `mindk` dragon kills and fewer than `maxdk` (when `maxdk` is set),
it adds `torments` - 10 to the player's grave fights. With the default of 10 nothing changes.

## Installing on Resurrection
1. Copy `tormentsconfig.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'tormentsconfig'` to `resurrection_bundled_modules()` and
   `'tormentsconfig' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| torments | Torments players start with on a new day | int | 10 |
| mindk | Minimum DK required before the effect applies | int | 0 |
| maxdk | DK at which the effect stops (0 = no maximum) | int | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/tormentsconfig.php`](../../modules/tormentsconfig.php),
[`docs/modules/tormentsconfig.md`](../../docs/modules/tormentsconfig.md).
