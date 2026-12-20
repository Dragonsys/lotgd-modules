# Date Display on Index

`timeindex.php` · **Category:** General · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows the current real-world date ("Today is: Monday the 1st of January, 2007") in large text on the game's front
(login) page, either above the login form or centred at the foot of the page, in a colour the administrator picks.

## Installing on Resurrection
1. Copy `timeindex.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `timeindex` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'timeindex'` to `resurrection_bundled_modules()` and
   `'timeindex' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| hook | Where it displays: 1 Above Login, 2 Below Template Selector (page foot) | 1 |
| color | Colour code of the text | 3 (Dark Cyan) |

## Changes from the original
- Version raised from 0.11 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/timeindex/timeindex.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard; dropped the closing `?>`.
- The colour setting is read as a string.
- **Display fix:** the date format was written in a double-quoted string, where `\e` is the escape control character,
  and its `of` was not escaped (`o` is the ISO year in `date()`), so on any PHP since 5.4 the line read like
  "Monday \th[ESC] 1st 2007f January, 2007". The format is now `'l \t\h\e jS \o\f F, Y'`, which prints
  "Monday the 1st of January, 2007" as the author meant.

## Limits on Resurrection
- In the colour list "Bright Cyan" uses code `3`, the same as Dark Cyan, so the list shows only one choice for `3`
  (as in the original; there is no Bright Cyan).
- Resurrection's front page has no template selector; with `hook` = 2 the date shows at the foot of the page's
  content. The date uses the server's PHP time zone.

## Original
The unconverted module and its documentation: [`classic-lotgd/timeindex.php`](../../classic-lotgd/timeindex.php),
[`docs/modules/timeindex.md`](../../docs/modules/timeindex.md).
