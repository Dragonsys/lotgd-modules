# Stumble

`stumble.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Jake Taft (Zanzaras)

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-page forest event with no choices: the player trips while stalking an evil-looking bunny, hits their head on a
rock and loses a share of their maximum hitpoints. If that kills them they lose all their gold and remaining turns and
a news line is posted; otherwise they find some gems in the grass (or, with the reward set to 0, just a laughing bunny).

## Installing on Resurrection
1. Unzip `stumble.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `stumble.php`
   in `modules/` and this README in `docs/stumble/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `stumble` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'stumble'` to `resurrection_bundled_modules()` and
   `'stumble' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| stumblereward | int | Number of gems a player can find | 1 |
| stumbledamage | int | Percentage of max hitpoints lost on falling | 25 |

No player preferences.

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/stumble/stumble.zip>). Nothing else changed from the tested 2.0.
- Replaced the short open tag `<?` with `<?php` and added the entry guard.
- Removed the closing `?>` at the end of the file.
- The two settings are read as integers, and the damage is rounded to an integer (it was a float, which would turn
  the player's hitpoints into a float).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/stumble.php`](../../classic-lotgd/stumble.php),
[`docs/modules/stumble.md`](../../docs/modules/stumble.md).
