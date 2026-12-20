# New Day Info in Stats

`newdaystats.php` · **Category:** Stat Display · **Version:** 1.0.1 · **Author:** Derek0

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Next New Day" line under "Vital Info" in the character stats, showing the real time left until the next game
day, formatted like "5h, 12m, 03s (real time)".

## Installing on Resurrection
1. Copy `newdaystats.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `newdaystats` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'newdaystats'` to `resurrection_bundled_modules()` and
   `'newdaystats' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.01 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newdaystats/newdaystats.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard.

## Limits on Resurrection
- None known. The time is computed exactly as Resurrection's own home page does it (`date()` on
  `secondstonextgameday()`, which counts from local midnight), so the doc's timezone note does not apply; only a
  daylight-saving change during the day could skew it by an hour, as on the home page.
- The install and uninstall messages print on the Modules page as before.

## Original
The unconverted module and its documentation: [`classic-lotgd/newdaystats.php`](../../classic-lotgd/newdaystats.php),
[`docs/modules/newdaystats.md`](../../docs/modules/newdaystats.md).
