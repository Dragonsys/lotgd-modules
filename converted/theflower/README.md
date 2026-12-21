# the Flower

`theflower.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tiny forest event with no choices: the player finds a patch of wild flowers. A 1–100 roll at or below `percentage`
means they step in dragon dung and lose 1 charm (only if they have any); otherwise they pin a flower on their armor
and gain 1 charm.

## Installing on Resurrection
1. Unzip `theflower.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `theflower.php` in `modules/` and this README in `docs/theflower/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `theflower` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'theflower'` to `resurrection_bundled_modules()` and
   `'theflower' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| percentage | range 10–100, step 2 | "Chance player gains or loses 1 charm" (in fact the chance of losing it) | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/theflower/theflower.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The `percentage` setting is read as an integer.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/theflower.php`](../../classic-lotgd/theflower.php),
[`docs/modules/theflower.md`](../../docs/modules/theflower.md).
