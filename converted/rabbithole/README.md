# Rabbit Hole

`rabbithole.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-page forest event with no choices. With the set chance (50% by default) the player gets a foot stuck in a
rabbit hole and loses a forest turn (if they have one); otherwise they rest under a tree and gain a forest turn.

## Installing on Resurrection
1. Unzip `rabbithole.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `rabbithole.php` in `modules/` and this README in `docs/rabbithole/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `rabbithole` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'rabbithole'` to `resurrection_bundled_modules()` and
   `'rabbithole' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Default | Description |
|---|---|---|---|
| `percentage` | range 10-100, step 2 | 50 | Chance (%) the player loses a turn; otherwise they gain one |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rabbithole/rabbithole.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The chance setting is cast to an integer before it is compared with the roll (settings are stored as strings).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/rabbithole.php`](../../classic-lotgd/rabbithole.php),
[`docs/modules/rabbithole.md`](../../docs/modules/rabbithole.md).
