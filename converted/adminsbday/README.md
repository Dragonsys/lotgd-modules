# SysAdmin's Birth Day Gifts module

`adminsbday.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Daniel Kalchev

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
On the configured date (mm-dd, server time), a player's next new day or village visit gives them a one-off gift of
donation points, gems and gold, with a birthday message, and logs each part. A preference marks that the player has
had the gift.

## Installing on Resurrection
1. Unzip `adminsbday.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `adminsbday.php` in `modules/` and this README in `docs/adminsbday/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `adminsbday` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'adminsbday'` to `resurrection_bundled_modules()` and
   `'adminsbday' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| date | Holiday date (mm-dd) | 12-14 |
| givepoints | Donation points to give | 500 |
| givegems | Gems to give | 50 |
| givegold | Gold to give | 5000 |

Player preference: `gotgift`, whether the player has received the gifts (default 0).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/adminsbday/adminsbday.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The three amounts are cast to integers (an empty setting in arithmetic is a TypeError in PHP 8).
- Donation, gems and gold are kept at 0 or more after the gift. They are unsigned columns, and a negative amount set by
  an admin would have stopped the page on strict MariaDB; 1.1.2 on non-strict MySQL stored 0 anyway.

## Limits on Resurrection
- `gotgift` is never reset, so each player gets the gift once ever, not once a year (as in 1.1.2). Clear it by hand
  to give it again.
- Two leftover `debug()` calls print the dates for staff who see debug output (as in 1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/adminsbday.php`](../../classic-lotgd/adminsbday.php),
[`docs/modules/adminsbday.md`](../../docs/modules/adminsbday.md).
