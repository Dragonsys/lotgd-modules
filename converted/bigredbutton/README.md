# Big Red Button

`bigredbutton.php` · **Category:** Joke · **Version:** 1.0 · **Author:** dying

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A joke module. While it is active, every village and forest page shows "OMGWTFBBQ, its teh GREEN DRAGON!!", blocks
every link and offers only a "SLAY DRAGON" link. That leads to a "You have slain the dragon! YOUR WINNER!" page whose
only link goes back to the village, which shows the button again. Nothing in the game changes; players are stuck in
the loop until the module is deactivated. Do not enable it on a live server except as a deliberate prank.

## Installing on Resurrection
1. Copy `bigredbutton.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'bigredbutton'` to `resurrection_bundled_modules()` and
   `'bigredbutton' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.

## Limits on Resurrection
- None known. The module's own page changes nothing, so it needs no form.

## Original
The unconverted module and its documentation: [`modules/bigredbutton.php`](../../modules/bigredbutton.php),
[`docs/modules/bigredbutton.md`](../../docs/modules/bigredbutton.md).
