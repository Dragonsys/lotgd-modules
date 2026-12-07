# New Day Info in Stats

`newdaystats.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** Derek0

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds a "Next New Day" line under "Vital Info" in the character stats, showing the real time left until the next game
day, formatted like "5h, 12m, 03s (real time)".

## Installing on Resurrection
1. Copy `newdaystats.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'newdaystats'` to `resurrection_bundled_modules()` and
   `'newdaystats' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.01 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.

## Limits on Resurrection
- None known. The time is computed exactly as Resurrection's own home page does it (`date()` on
  `secondstonextgameday()`, which counts from local midnight), so the doc's timezone note does not apply; only a
  daylight-saving change during the day could skew it by an hour, as on the home page.
- The install and uninstall messages print on the Modules page as before.

## Original
The unconverted module and its documentation: [`modules/newdaystats.php`](../../modules/newdaystats.php),
[`docs/modules/newdaystats.md`](../../docs/modules/newdaystats.md).
