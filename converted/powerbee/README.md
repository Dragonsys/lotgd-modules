# Power Bee

`powerbee.php` · **Category:** Forest Specials · **Version:** 3.0.1 · **Author:** Fliquid

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tiny forest event: a "Power Bee" stings the player and raises their current hitpoints by level x
`minhitpoints` to level x `maxhitpoints` (default level x 1 to level x 5). Only current hitpoints go up, so they can
exceed the maximum until the next heal or new day. There are no choices; the gain is written to the debug log.

## Installing on Resurrection
1. Unzip `powerbee.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `powerbee.php` in `modules/` and this README in `docs/powerbee/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `powerbee` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'powerbee'` to `resurrection_bundled_modules()` and
   `'powerbee' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| minhitpoints | Minimum hitpoints increase per level | range 1-5 | 1 |
| maxhitpoints | Maximum hitpoints increase per level | range 1-5 | 5 |

## Changes from the original
- Version raised from 2.1 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/powerbee/powerbee.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The settings and the level are cast to integers before they are multiplied (settings are stored as text), and the
  gain is cast to an integer (`e_rand()` returns a float when both ends are equal; a float in the integer `hitpoints`
  column is a PHP 8 deprecation, fatal here). The settings are read with the module named.

## Limits on Resurrection
- The `travel` event (chance 20) is kept registered but never fires: travel events belong to the Cities module, which
  Resurrection does not have. Only the forest event (chance 25) happens.

## Original
The unconverted module and its documentation: [`classic-lotgd/powerbee.php`](../../classic-lotgd/powerbee.php),
[`docs/modules/powerbee.md`](../../docs/modules/powerbee.md).
