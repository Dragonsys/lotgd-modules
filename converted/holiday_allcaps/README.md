# Holiday - ALL CAPS day

`holiday_allcaps.php` · **Category:** Holiday Texts · **Version:** 2.0 · **Author:** sixf00t4

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A holiday text filter that turns all game text into capital letters on one day of the year (default October 22, Caps Lock Day). The new-line, bold, centre, italic and orange codes (the letters n, b, c, i and q after a backtick) and the `/me` command are turned back to lower case so they still work. Players can opt out with a preference.

## Installing on Resurrection
1. Copy `holiday_allcaps.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'holiday_allcaps'` to `resurrection_bundled_modules()` and
   `'holiday_allcaps' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting or preference | Description | Default |
|---|---|---|
| setting `activate` | Activation date (mm-dd), checked against the server date | `10-22` |
| player preference `user_ignore` | Ignore ALL CAPS DAY text | No |

## Changes from the original
- Version raised from 20051022 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard, and dropped the closing `?>`.
- `split("-", ...)` (removed in PHP 7, a fatal error on every page) is now `explode()`. A setting without a month or a day part counts as 0 and the holiday stays off, instead of raising an undefined-index diagnostic.
- The hook leaves `$args` alone when its `text` is missing or is not a string, and the text function casts its input to a string (PHP 8 refuses `null` in string functions).
- `get_module_pref()` and `get_module_setting()` name the module instead of relying on the "most recent module".

## Limits on Resurrection
- The date is the server's date (the game's time zone setting), checked on every page, with no per-player time zone.
- The filter works on plain text only: the game passes the text of `output()`, navigation items, page titles and commentary through the `holiday` hook; text printed as HTML (`output(..., true)`, `rawoutput()`) is not changed. A player can switch every holiday text off with the game's own "Always disable all holiday related text replacements" preference as well as this module's own opt-out.
- The word swaps are plain string and regular expression replacements, so they also hit parts of longer words, as in the original.
- Only a few lower-case colour codes are restored. Every other lower-case colour code (for example the ones for e, g and t) becomes its upper-case partner on that day, so some colours change, as in the original.

## Original
The unconverted module and its documentation: [`modules/holiday_allcaps.php`](../../modules/holiday_allcaps.php),
[`docs/modules/holiday_allcaps.md`](../../docs/modules/holiday_allcaps.md).
