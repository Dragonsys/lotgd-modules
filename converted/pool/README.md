# Pool of Water

`pool.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small forest event: the player finds a clear pool of water. Drinking from it gives one of five small bonuses with
equal odds: one extra forest turn, one gold coin, or 1, 2 or 3 hitpoints (which can go above the maximum). Not
drinking does nothing.

## Installing on Resurrection
1. Unzip `pool.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `pool.php` in
   `modules/` and this README in `docs/pool/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pool` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pool'` to `resurrection_bundled_modules()` and
   `'pool' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pool/pool.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Nothing else needed changing.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/pool.php`](../../classic-lotgd/pool.php),
[`docs/modules/pool.md`](../../docs/modules/pool.md).
