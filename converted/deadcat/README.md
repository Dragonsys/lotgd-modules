# Dead Cat

`deadcat.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tiny graveyard event with no choices: the dead player sees something running at them and drops a tombstone on it.
Two times in five it was a cat, and Ramius is pleased: +1 torment (grave fight) and `minfav`-`maxfav` favour
(3-8 by default). Otherwise there was nothing there, or it was only a big hairy bug.

## Installing on Resurrection
1. Unzip `deadcat.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `deadcat.php`
   in `modules/` and this README in `docs/deadcat/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `deadcat` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'deadcat'` to `resurrection_bundled_modules()` and
   `'deadcat' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| name | Who grants the favour (display only) | string | Ramius |
| minfav | Minimum favour | range 1-25 | 3 |
| maxfav | Maximum favour | range 2-50 | 8 |

## Changes from the original
- Version raised from 1.4 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/deadcat/deadcat.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast the favour settings to integers before `e_rand()` (an empty string there is a TypeError in PHP 8), and the
  favour roll to an integer (`e_rand()` returns a float when both ends are equal).

## Limits on Resurrection
- None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/deadcat.php`](../../classic-lotgd/deadcat.php),
[`docs/modules/deadcat.md`](../../docs/modules/deadcat.md).
