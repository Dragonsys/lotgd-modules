# Charm Display

`charmdisplay.php` · **Category:** Stat Display · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets players show their charm, and an optional compliment based on it, under Personal Info in the character stats.
Both are player preferences, off by default. The compliment is one of five titles (separate lists for female and male
characters) chosen by four charm thresholds.

## Installing on Resurrection
1. Unzip `charmdisplay.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `charmdisplay.php` in `modules/` and this README in `docs/charmdisplay/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `charmdisplay` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'charmdisplay'` to `resurrection_bundled_modules()` and
   `'charmdisplay' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| one | Threshold of Level One (minimum charm of level two) | int | 10 |
| two | Threshold of Level Two | int | 30 |
| three | Threshold of Level Three | int | 50 |
| four | Threshold of Level Four (level five is anything above) | int | 70 |
| onef … fivef | Female titles, levels 1-5 | text | Plain, Cute, Pretty, Gorgeous, Beautiful |
| onem … fivem | Male titles, levels 1-5 | text | Plain, Muscular, Handsome, Ravishing, Debonair |

| Preference | Description | Type | Default |
|---|---|---|---|
| user_showcharm | Show charm in the stats | bool | 0 |
| user_esteem | Show the compliment | bool | 0 |

## Changes from the original
- Version raised from 0.2 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/charmdisplay/charmdisplay.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard and removed the closing `?>`.
- The charm and the four thresholds are cast to integers before they are compared (settings are strings).
- The compliment starts empty, so thresholds set out of order can no longer leave it undefined (a fatal notice on
  Resurrection).

## Limits on Resurrection
- The original's extra `user_prefs` array (a copy of `prefs`) is still in the module info; the game ignores it, as
  1.1.2 did.

## Original
The unconverted module and its documentation: [`classic-lotgd/charmdisplay.php`](../../classic-lotgd/charmdisplay.php),
[`docs/modules/charmdisplay.md`](../../docs/modules/charmdisplay.md).
