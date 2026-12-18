# Dragonkill Sum Display

`dksum.php` · **Category:** General · **Version:** 2.0 · **Author:** Chris Vorndran, idea by Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Prints one line on the login (home) page with the total number of dragon kills of every account on the server, worded
by the admin, for example "Soaring high over Degolburg, you can see 42 Dragon banners whipped about in the wind." The
text, the word used for the kills (banners, skulls, teeth...) and its colour are settings.

## Installing on Resurrection
1. Copy `dksum.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'dksum'` to `resurrection_bundled_modules()` and
   `'dksum' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| color | Colour of the text (a choice of the game's colours) | Dark Cyan |
| string | The line shown; `{city}` becomes the main village's name, `{count}` the dragon-kill total and `{type}` the word below | Soaring high over {city}, you can see {count} Dragon {type} whipped about in the wind. |
| type | The word for the kills (banners, skulls, teeth...) | banners |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- The colour setting is now a choice of the code letters themselves (for example `3`, not a backtick and the letter),
  so the choice list holds plain letters (as the converted `timeindex` does). A value saved by the original still works.
- **Bug fix:** "Bright Cyan" had the same code as "Dark Cyan" (`3`); it is now the bright cyan code `#`.
- The total is cast to a whole number (an empty accounts table gave `NULL` to `number_format()`, a PHP 8.1
  deprecation) and the accounts table name goes through `db_prefix()`.
- The two texts are read as strings before they are searched.
- Added a title line to the settings page and removed an unused `global $session`.

## Limits on Resurrection
- The total counts every account, including staff and accounts that were never played.
- `dkreguser` also prints a dragon-kill total on the login page; activating both shows two lines (see its README).

## Original
The unconverted module and its documentation: [`modules/dksum.php`](../../modules/dksum.php),
[`docs/modules/dksum.md`](../../docs/modules/dksum.md).
