# Solar Eclipse

`solar.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small forest event: a solar eclipse darkens the sky. Watching it, with at least 3 turns left, gives +2 turns (1 in
7), -2 turns (2 in 7), -1 turn (2 in 7) or +1 hitpoint (2 in 7); with fewer than 3 turns nothing happens. Walking on
makes the player stumble and lose 5 hitpoints.

## Installing on Resurrection
1. Unzip `solar.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `solar.php` in
   `modules/` and this README in `docs/solar/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `solar` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'solar'` to `resurrection_bundled_modules()` and
   `'solar' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.5 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/solar/solar.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.

## Limits on Resurrection
None known. As in the original, the 5 hitpoints lost for walking on can leave a player at 0 or fewer hitpoints
without dying (hitpoints is a signed column, so this does not stop the page). The turn losses only happen with 3 or
more turns, so turns never go below 0.

## Original
The unconverted module and its documentation: [`classic-lotgd/solar.php`](../../classic-lotgd/solar.php),
[`docs/modules/solar.md`](../../docs/modules/solar.md).
