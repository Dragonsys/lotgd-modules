# Holiday - April Fool's day

`holiday_fools.php` · **Category:** Holiday Texts · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
On April 1 (configurable) the game text is rewritten into Swedish-Chef style "bork bork" speech: ". " gains "Bork bork.", ", " gains "bork,", and several letter patterns are stretched (" h" becomes " hoor", " v" becomes " veer", "e " becomes "eer ", and so on). Players can opt out with a preference.

## Installing on Resurrection
1. Unzip `holiday_fools.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `holiday_fools.php` in `modules/` and this README in `docs/holiday_fools/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `holiday_fools` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'holiday_fools'` to `resurrection_bundled_modules()` and
   `'holiday_fools' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting or preference | Description | Default |
|---|---|---|
| setting `activate` | Activation date (mm-dd), checked against the server date | `4-1` |
| player preference `user_ignore` | Ignore April Fools holiday text | No |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/holiday_fools/holiday_fools.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard, and dropped the closing `?>`.
- `split("-", ...)` (removed in PHP 7, a fatal error on every page) is now `explode()`. A setting without a month or a day part counts as 0 and the holiday stays off, instead of raising an undefined-index diagnostic.
- The hook leaves `$args` alone when its `text` is missing or is not a string, and the text function casts its input to a string (PHP 8 refuses `null` in string functions).
- `get_module_pref()` and `get_module_setting()` name the module instead of relying on the "most recent module".

## Limits on Resurrection
- The date is the server's date (the game's time zone setting), checked on every page, with no per-player time zone.
- The filter works on plain text only: the game passes the text of `output()`, navigation items, page titles and commentary through the `holiday` hook; text printed as HTML (`output(..., true)`, `rawoutput()`) is not changed. A player can switch every holiday text off with the game's own "Always disable all holiday related text replacements" preference as well as this module's own opt-out.
- The word swaps are plain string and regular expression replacements, so they also hit parts of longer words, as in the original.
- The replacements are applied to the raw text, so they can also touch a colour code followed by a space or a word that starts the same way, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/holiday_fools.php`](../../classic-lotgd/holiday_fools.php),
[`docs/modules/holiday_fools.md`](../../docs/modules/holiday_fools.md).
