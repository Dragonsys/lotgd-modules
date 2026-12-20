# Leprechaun

`lep.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert, Converted by: Arune

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-page forest event: the player comes across a leprechaun relieving himself and quietly takes some gold from his
unattended pot. The amount is random, between `mingold` and `maxgold` gold per player level (10 to 25 per level by
default), and is written to the debug log. There are no choices and no daily limit.

## Installing on Resurrection
1. Unzip `lep.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `lep.php` in
   `modules/` and this README in `docs/lep/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `lep` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'lep'` to `resurrection_bundled_modules()` and
   `'lep' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| mingold | Minimum gold to steal, per player level | range 1-100 | 10 |
| maxgold | Maximum gold to steal, per player level | range 5-200 (step 5) | 25 |

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lep/lep.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Removed the `<br>` from the author text (author text is shown escaped); it now reads "Robert, Converted by: Arune".
- Cast `mingold` and `maxgold` to integers before multiplying by the level (a `''` setting is a TypeError in PHP 8).
- Cast the gold found to an integer: `e_rand()` returns a float when both bounds are equal, which would make the
  player's gold a float.

## Limits on Resurrection
- If `mingold` is set above `maxgold`, `e_rand()` swaps the bounds, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/lep.php`](../../classic-lotgd/lep.php),
[`docs/modules/lep.md`](../../docs/modules/lep.md).
