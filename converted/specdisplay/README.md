# Specialty Display

`specdisplay.php` · **Category:** Stat Display · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Specialty" line under "Vital Info" in the character stats (both names are settings), showing the name of the
player's current specialty as the specialty modules report it. Players can turn it off with a preference.

## Installing on Resurrection
1. Copy `specdisplay.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `specdisplay` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'specdisplay'` to `resurrection_bundled_modules()` and
   `'specdisplay' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| title | Title of Category that it goes under | text | Vital Info |
| name | Name of Stat Display | text | Specialty |

| Preference | Description | Type | Default |
|---|---|---|---|
| user_showspec | Do you wish for Specialty to be displayed | bool | 1 |

## Changes from the original
- Version raised from 0.2 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/specdisplay/specdisplay.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard and removed the closing `?>`.
- A player with no specialty (e.g. right after a dragon kill) read a missing array key, a fatal notice on Resurrection
  (the doc's Notes); the line now shows empty, as 1.1.2 showed it.

## Limits on Resurrection
- The original's extra `user_prefs` array is still in the module info; the game ignores it, as 1.1.2 did.
- It still calls the `specialtynames` hook on each call, even with the display off (as the original).

## Original
The unconverted module and its documentation: [`classic-lotgd/specdisplay.php`](../../classic-lotgd/specdisplay.php),
[`docs/modules/specdisplay.md`](../../docs/modules/specdisplay.md).
