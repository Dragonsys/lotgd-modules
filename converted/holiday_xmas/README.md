# Holiday - Christmas

`holiday_xmas.php` · **Category:** Holiday Texts · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
During a date window (default December 15 to 25) the game text is re-themed for Christmas: the forest becomes the Winter Wonderland, the dragon the Abominable Snowman, the Bank Scrooge's House, the inn an Igloo, the village and the capital the North Pole, and so on. Players can opt out with a preference.

## Installing on Resurrection
1. Unzip `holiday_xmas.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `holiday_xmas.php` in `modules/` and this README in `docs/holiday_xmas/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `holiday_xmas` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'holiday_xmas'` to `resurrection_bundled_modules()` and
   `'holiday_xmas' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting or preference | Description | Default |
|---|---|---|
| setting `start` | Activation start date (mm-dd) | `12-15` |
| setting `end` | Activation end date (mm-dd), included | `12-25` |
| player preference `user_ignore` | Ignore Christmas Holiday text | No |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/holiday_xmas/holiday_xmas.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard, and dropped the closing `?>`.
- `split("-", ...)` (removed in PHP 7, a fatal error on every page) is now `explode()`. A setting without a month or a day part counts as 0 and the holiday stays off, instead of raising an undefined-index diagnostic.
- The hook leaves `$args` alone when its `text` is missing or is not a string, and the text function casts its input to a string (PHP 8 refuses `null` in string functions).
- `get_module_pref()` and `get_module_setting()` name the module instead of relying on the "most recent module".
- **The date window.** The original compared month and day separately, so a window that crosses a month (11-28 to 12-05) or the turn of the year (12-20 to 01-06) never matched. It now compares the calendar position (month and day together): a window whose end lies before its start runs over the New Year. A start or end that is missing or not a real date keeps the holiday off.
- The capital's name is escaped with `preg_quote()` before it goes into the regular expression (a name with `(`, `+` or `'` broke it), and an empty name is skipped (it would have matched everywhere).
- Every `preg_replace()` goes through a small helper that keeps the text when a pattern fails (PHP 8 refuses the `null` it returns).

## Limits on Resurrection
- The date is the server's date (the game's time zone setting), checked on every page, with no per-player time zone.
- The filter works on plain text only: the game passes the text of `output()`, navigation items, page titles and commentary through the `holiday` hook; text printed as HTML (`output(..., true)`, `rawoutput()`) is not changed. A player can switch every holiday text off with the game's own "Always disable all holiday related text replacements" preference as well as this module's own opt-out.
- The word swaps are plain string and regular expression replacements, so they also hit parts of longer words, as in the original.
- The Christmas replacements are broad and case-insensitive ("Bank", "Village", "Dragon" and so on), so they also change words that contain them, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/holiday_xmas.php`](../../classic-lotgd/holiday_xmas.php),
[`docs/modules/holiday_xmas.md`](../../docs/modules/holiday_xmas.md).
