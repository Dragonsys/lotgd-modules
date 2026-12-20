# Holy Man

`holyman.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small graveyard event with no choices: while looking for souls to torment, the dead player meets a holy man who
repels them. Players with at least one dragon kill lose one grave fight (if they have any) and `favourloss` favour,
not below 0. Players with no dragon kills run away unharmed.

## Installing on Resurrection
1. Unzip `holyman.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `holyman.php`
   in `modules/` and this README in `docs/holyman/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `holyman` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'holyman'` to `resurrection_bundled_modules()` and
   `'holyman' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| favourloss | Amount of favour to lose | range 1-30 | 20 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/holyman/holyman.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast the `favourloss` setting to an integer before comparing and subtracting (settings are strings).

## Limits on Resurrection
- None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/holyman.php`](../../classic-lotgd/holyman.php),
[`docs/modules/holyman.md`](../../docs/modules/holyman.md).
