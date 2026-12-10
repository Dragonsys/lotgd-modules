# Big Red Button

`bigredbutton.php` · **Category:** Joke · **Version:** 1.0.1 · **Author:** dying

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A joke module. While it is active, every village and forest page shows "OMGWTFBBQ, its teh GREEN DRAGON!!", blocks
every link and offers only a "SLAY DRAGON" link. That leads to a "You have slain the dragon! YOUR WINNER!" page whose
only link goes back to the village, which shows the button again. Nothing in the game changes; players are stuck in
the loop until the module is deactivated. Do not enable it on a live server except as a deliberate prank.

## Installing on Resurrection
1. Copy `bigredbutton.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `bigredbutton` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'bigredbutton'` to `resurrection_bundled_modules()` and
   `'bigredbutton' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bigredbutton/bigredbutton.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.

## Limits on Resurrection
- None known. The module's own page changes nothing, so it needs no form.

## Original
The unconverted module and its documentation: [`modules/bigredbutton.php`](../../modules/bigredbutton.php),
[`docs/modules/bigredbutton.md`](../../docs/modules/bigredbutton.md).
