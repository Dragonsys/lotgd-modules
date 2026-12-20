# Holiday - Talk like a Troll day

`holiday_troll.php` · **Category:** Holiday Texts · **Version:** 2.0.1 · **Author:** CortalUX

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
On September 19 (configurable) the game text is rewritten into troll speak: you/your become 'oo/oor, "the" becomes "t'", "-ing" becomes "-'ng", "and" becomes "ahn", numbers one to ten become "eeny" and "miney" counting, gold and money become "spahkewes", gems become "Shi'nies", Forest becomes Grash, "new day" becomes "Nu dah". Players can opt out with a preference. The module comes with a small readme in its own folder.

## Installing on Resurrection
1. Unzip `holiday_troll.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `holiday_troll.php` in `modules/`, the `holiday_troll/` folder in `modules/` and this README in
   `docs/holiday_troll/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `holiday_troll` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'holiday_troll'` to `resurrection_bundled_modules()` and
   `'holiday_troll' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting or preference | Description | Default |
|---|---|---|
| setting `activate` | Activation date (mm-dd), checked against the server date | `9-19` |
| player preference `user_ignore` | Ignore Talk Like A Troll text | No |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/holiday_troll/holiday_troll.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard, and dropped the closing `?>`.
- `split("-", ...)` (removed in PHP 7, a fatal error on every page) is now `explode()`. A setting without a month or a day part counts as 0 and the holiday stays off, instead of raising an undefined-index diagnostic.
- The hook leaves `$args` alone when its `text` is missing or is not a string, and the text function casts its input to a string (PHP 8 refuses `null` in string functions).
- `get_module_pref()` and `get_module_setting()` name the module instead of relying on the "most recent module".
- **The opt-out.** The preference was named `ignore`, but the game's Preferences page shows only preferences whose name starts with `user_`, so no player could switch the text off. It is now `user_ignore`, as in the other holiday modules. A value stored under the old name is not carried over.
- `eregi_replace()` (removed in PHP 7) is now a case-insensitive `preg_replace()`.
- The `holiday` hook was registered twice; it is registered once.
- Every `preg_replace()` goes through a small helper that keeps the text when a pattern fails (PHP 8 refuses the `null` it returns).

## Limits on Resurrection
- The date is the server's date (the game's time zone setting), checked on every page, with no per-player time zone.
- The filter works on plain text only: the game passes the text of `output()`, navigation items, page titles and commentary through the `holiday` hook; text printed as HTML (`output(..., true)`, `rawoutput()`) is not changed. A player can switch every holiday text off with the game's own "Always disable all holiday related text replacements" preference as well as this module's own opt-out.
- The word swaps are plain string and regular expression replacements, so they also hit parts of longer words, as in the original.
- The original's ``str_replace("[^`]!", ", unh!", ...)`` treats the pattern as literal text, so that ending never appears; I left it as it was. "seven" gives the same text as "six", as in the original.
- The September 19 default is the same day as Talk like a Pirate day, so with both modules active on that day the texts are changed one after the other. Change one of the dates if that is not wanted.

## Original
The unconverted module and its documentation: [`classic-lotgd/holiday_troll.php`](../../classic-lotgd/holiday_troll.php),
[`docs/modules/holiday_troll.md`](../../docs/modules/holiday_troll.md), [`classic-lotgd/holiday_troll/`](../../classic-lotgd/holiday_troll/).
