# Forest Turn win/lose

`forestturn.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** JT Traub, based on code from 4winz

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with no choices. With the `percentgain` chance the player drinks from a warrior's wineskin and gains a
forest fight; otherwise a sleepy flower scent makes them nap and lose one (if they have any left).

## Installing on Resurrection
1. Unzip `forestturn.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `forestturn.php` in `modules/` and this README in `docs/forestturn/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `forestturn` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'forestturn'` to `resurrection_bundled_modules()` and
   `'forestturn' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| percentgain | Chance to gain a turn, otherwise lose one (0–100) | 55 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestturn/forestturn.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The author text had an HTML line break (`<br>`), which would show escaped; it is now "JT Traub, based on code from
  4winz".
- The `percentgain` setting is read as an integer before it is compared.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/forestturn.php`](../../classic-lotgd/forestturn.php),
[`docs/modules/forestturn.md`](../../docs/modules/forestturn.md).
