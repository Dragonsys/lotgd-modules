# Holiday - Thanksgiving

`holiday_thanksgiving.php` · **Category:** Holiday Texts · **Version:** 2.0 · **Author:** Sixf00t4

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
On Thanksgiving (default November 24, configurable) the game words are swapped for Thanksgiving jokes: Dragon becomes Turkey, Forest the Place of Thanks, the village and the capital Plymouth Rock, Bank Squanto's TeePee, the inn a cornucopia, ale cranberry juice, kill and Slay harvest. "Gobble." is added after every sentence and "gobble gobble," after every comma. Players can opt out with a preference.

## Installing on Resurrection
1. Copy `holiday_thanksgiving.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'holiday_thanksgiving'` to `resurrection_bundled_modules()` and
   `'holiday_thanksgiving' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting or preference | Description | Default |
|---|---|---|
| setting `activate` | Activation date (mm-dd), checked against the server date | `11-24` |
| player preference `user_ignore` | Ignore Thanksgiving Holiday text | No |

## Changes from the original
- Version raised from 20051123 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard, and dropped the closing `?>`.
- `split("-", ...)` (removed in PHP 7, a fatal error on every page) is now `explode()`. A setting without a month or a day part counts as 0 and the holiday stays off, instead of raising an undefined-index diagnostic.
- The hook leaves `$args` alone when its `text` is missing or is not a string, and the text function casts its input to a string (PHP 8 refuses `null` in string functions).
- `get_module_pref()` and `get_module_setting()` name the module instead of relying on the "most recent module".
- The capital's name is escaped with `preg_quote()` before it goes into the regular expression (a name with `(`, `+` or `'` broke it), and an empty name is skipped (it would have matched everywhere).
- Every `preg_replace()` goes through a small helper that keeps the text when a pattern fails (PHP 8 refuses the `null` it returns).

## Limits on Resurrection
- The date is the server's date (the game's time zone setting), checked on every page, with no per-player time zone.
- The filter works on plain text only: the game passes the text of `output()`, navigation items, page titles and commentary through the `holiday` hook; text printed as HTML (`output(..., true)`, `rawoutput()`) is not changed. A player can switch every holiday text off with the game's own "Always disable all holiday related text replacements" preference as well as this module's own opt-out.
- The word swaps are plain string and regular expression replacements, so they also hit parts of longer words, as in the original.
- US Thanksgiving moves from year to year; change the date setting each year.
- `kill` is replaced as plain text, so words such as "skill" change as well, as in the original.

## Original
The unconverted module and its documentation: [`modules/holiday_thanksgiving.php`](../../modules/holiday_thanksgiving.php),
[`docs/modules/holiday_thanksgiving.md`](../../docs/modules/holiday_thanksgiving.md).
