# Newbie Start

`newbstart.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Middleclaw

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives each player a one-time starting bonus at their first new day after the module is active: `gems1` gems, `gold1`
gold and `favor1` x 100 favor. No message is shown. Players who already existed when the module was installed also
get it at their next new day, because the preference starts at 0.

## Installing on Resurrection
1. Unzip `newbstart.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `newbstart.php` in `modules/` and this README in `docs/newbstart/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `newbstart` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'newbstart'` to `resurrection_bundled_modules()` and
   `'newbstart' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| gems1 | Gems to grant a starting player | range 0-50 | 5 |
| favor1 | Resurrections to grant a starting player (x100 favor) | range 0-25 | 5 |
| gold1 | Gold to grant a starting player | range 0-50000, step 1000 | 5000 |

| Preference | Description | Type | Default |
|---|---|---|---|
| bonus | Has the user received a bonus? | int | 0 |

## Changes from the original
- Version raised from Build 1.00 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/newbstart/newbstart.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Removed the colour code from the author (`` `1Middleclaw ``): Resurrection shows the author as plain escaped text.
- Cast the three settings and the `bonus` preference to integers before they are used in arithmetic (module settings
  are strings; PHP 8 rules).

## Limits on Resurrection
- The version is kept as written, `Build 1.00`. It is not a plain number, but Resurrection compares versions with
  `version_compare()`, which finds it equal to itself, so registering it as `'Build 1.00'` works. A later release
  should use a plain number.

## Original
The unconverted module and its documentation: [`classic-lotgd/newbstart.php`](../../classic-lotgd/newbstart.php),
[`docs/modules/newbstart.md`](../../docs/modules/newbstart.md).
