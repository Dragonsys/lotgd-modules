# Grave Gem

`gravegem.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** Harry Balzitch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A graveyard special event for dead players. The player spots shiny stones on the ground and picks up 6 gems.
There is no choice, no cost and no cooldown beyond how often graveyard events fire.

## Installing on Resurrection
1. Unzip `gravegem.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gravegem.php` in `modules/` and this README in `docs/gravegem/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gravegem` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gravegem'` to `resurrection_bundled_modules()` and
   `'gravegem' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gravegem/gravegem.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.

## Limits on Resurrection
- Graveyard events only fire when the game's `gravechance` setting is above 0 (it defaults to 0); this was also true in 1.1.2.
- The fixed 6-gem reward is unchanged and generous (see the doc's Notes).

## Original
The unconverted module and its documentation: [`classic-lotgd/gravegem.php`](../../classic-lotgd/gravegem.php),
[`docs/modules/gravegem.md`](../../docs/modules/gravegem.md).
