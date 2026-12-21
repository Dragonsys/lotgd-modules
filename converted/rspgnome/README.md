# The RSP gnome

`rspgnome.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** Markus Wienhoefer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest special event: a three-armed gnome challenges the player to rock-paper-scissors. The first side to two
points wins (ties score nothing) and the gnome picks at random. Winning pays `e_rand(1,3)` × level × 10 gold; losing
costs the same amount, capped at the gold on hand.

## Installing on Resurrection
1. Unzip `rspgnome.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `rspgnome.php` in `modules/` and this README in `docs/rspgnome/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `rspgnome` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'rspgnome'` to `resurrection_bundled_modules()` and
   `'rspgnome' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
No settings.

| Preference | Type | Description | Default |
|---|---|---|---|
| playerpoints | int | Player's score in the current match | 0 |
| gnomepoints | int | Gnome's score in the current match | 0 |

## Changes from the original
- Version raised from 0.9 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rspgnome/rspgnome.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard; removed the closing `?>`.
- The two score preferences are read as integers (a preference is a string, and `'' + 1` is a TypeError in PHP 8).
- The gold won or lost is cast to an integer.

## Limits on Resurrection
None known. The event's choices stay GET links, as the bundled events' do.

## Original
The unconverted module and its documentation: [`classic-lotgd/rspgnome.php`](../../classic-lotgd/rspgnome.php),
[`docs/modules/rspgnome.md`](../../docs/modules/rspgnome.md).
