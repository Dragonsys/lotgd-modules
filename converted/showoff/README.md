# Showing Off

`showoff.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** Steve McCorry

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small forest event: the player comes across a crowd and may show off or pass on by. Showing off gives, 2 times in
3, `charm` charm and `gold` × level gold rolled at the player's feet; the other time the crowd pelts the player with
tomatoes and they lose `charm` charm. Passing by does nothing.

## Installing on Resurrection
1. Unzip `showoff.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `showoff.php`
   in `modules/` and this README in `docs/showoff/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `showoff` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'showoff'` to `resurrection_bundled_modules()` and
   `'showoff' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| charm | int | Charm gained or lost for showing off | 5 |
| gold | int | Gold gained, multiplied by level | 100 |

No player preferences.

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/showoff/showoff.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard; removed the closing `?>`.
- The `gold` and `charm` settings are read as integers (a setting is a string; `''` in arithmetic is a TypeError in
  PHP 8).
- The tomato result no longer takes charm below 0 (`charm` is unsigned on strict MariaDB, so a negative value stops
  the page). In 1.1.2 on non-strict MySQL a negative charm was stored as 0 anyway.
- The `gold` setting's label used `<br>` and the italic code `` `i ``, which Resurrection's settings page shows as text;
  the label now reads "How much gold does the player get for showing off? (multiplied by level)".

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/showoff.php`](../../classic-lotgd/showoff.php),
[`docs/modules/showoff.md`](../../docs/modules/showoff.md).
