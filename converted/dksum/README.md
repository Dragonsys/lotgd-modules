# Dragonkill Sum Display

`dksum.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Chris Vorndran, idea by Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Prints one line on the login (home) page with the total number of dragon kills of every account on the server, worded
by the admin, for example "Soaring high over Degolburg, you can see 42 Dragon banners whipped about in the wind." The
text, the word used for the kills (banners, skulls, teeth...) and its colour are settings.

## Installing on Resurrection
1. Unzip `dksum.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `dksum.php` in
   `modules/` and this README in `docs/dksum/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dksum` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dksum'` to `resurrection_bundled_modules()` and
   `'dksum' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| color | Colour of the text (a choice of the game's colours) | Dark Cyan |
| string | The line shown; `{city}` becomes the main village's name, `{count}` the dragon-kill total and `{type}` the word below | Soaring high over {city}, you can see {count} Dragon {type} whipped about in the wind. |
| type | The word for the kills (banners, skulls, teeth...) | banners |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dksum/dksum.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The colour setting is now a choice of the code letters themselves (for example `3`, not a backtick and the letter),
  so the choice list holds plain letters. A value saved by the original still works.
- **Bug fix:** "Bright Cyan" had the same code as "Dark Cyan" (`3`); it is now the bright cyan code `#`.
- The total is cast to a whole number (an empty accounts table gave `NULL` to `number_format()`, a PHP 8.1
  deprecation) and the accounts table name goes through `db_prefix()`.
- The two texts are read as strings before they are searched.
- Added a title line to the settings page and removed an unused `global $session`.

## Limits on Resurrection
- The total counts every account, including staff and accounts that were never played.
- `dkreguser` also prints a dragon-kill total on the login page; activating both shows two lines (see its README).

## Original
The unconverted module and its documentation: [`classic-lotgd/dksum.php`](../../classic-lotgd/dksum.php),
[`docs/modules/dksum.md`](../../docs/modules/dksum.md).
