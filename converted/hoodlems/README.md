# Hoodlems

`hoodlems.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Fliquid

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tiny forest event with no choices. With `percentage`% chance hoodlems drop from the trees and beat the player up,
costing 1 forest fight (if they have one); otherwise the player walks around them and gains 1 forest fight. Converted
by its author from the "Rabbit Hole" module; the text mentions unpaid drugs, which may not suit every server.

## Installing on Resurrection
1. Unzip `hoodlems.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `hoodlems.php` in `modules/` and this README in `docs/hoodlems/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `hoodlems` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'hoodlems'` to `resurrection_bundled_modules()` and
   `'hoodlems' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| percentage | range 10–100, step 2 | Chance (%) the player loses 1 turn; otherwise gains 1 | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/hoodlems/hoodlems.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The `percentage` setting is read as an integer.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/hoodlems.php`](../../classic-lotgd/hoodlems.php),
[`docs/modules/hoodlems.md`](../../docs/modules/hoodlems.md).
