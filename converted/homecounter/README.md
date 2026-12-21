# Homecounter

`homecounter.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows the time left until an event on the login (home) page, for example a launch or a contest: the admin's text
followed by the remaining time in years, months, days, hours, minutes and seconds, such as "Judgement day is in 3 years,
6 months, 26 days, 12 hours, 31 minutes and 45 seconds". Each unit can be switched off, and the unit words (singular and
plural) and the word before the last part can be changed to another language. When the time has passed it shows the
"time over" text, or zeros when that text is empty. With no `Text` nothing is shown.

## Installing on Resurrection
1. Unzip `homecounter.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `homecounter.php` in `modules/` and this README in `docs/homecounter/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `homecounter` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'homecounter'` to `resurrection_bundled_modules()` and
   `'homecounter' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. Set the event's date and time in its
   settings (the default date, 14 July 2006, has long passed, so a fresh install shows the "time over" text).

## Settings
| Setting | Description | Default |
|---|---|---|
| year, month, day | Date of the event (year 2005 to 3000, month 1 to 12, day 1 to 31) | 2006, 7, 14 |
| hour, minute, second | Time of the event (hour 0 to 24, minute 0 to 60, second 0 to 60) | 18, 6, 24 |
| Text | Text shown before the remaining time (colour codes allowed; empty shows nothing) | Judgement day is in |
| Overtext | Text shown when the time is over (empty shows zeros instead) | YES... JUDGEMENT DAY!!! |
| nameyear ... namesecond | Singular unit words | year, month, day, hour, minute, second |
| pnameyear ... pnamesecond | Plural unit words | years, months, days, hours, minutes, seconds |
| seperator | Word before the last part | and |
| showyear ... showsecond | Show that unit | 1 (all) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/homecounter/homecounter.zip>). Nothing else changed from the tested 2.0.
- **No JavaScript.** The original counted down live in the browser with an inline script, a `<body onload>` and a form
  with a read-only box, all of which the game's Content Security Policy blocks (and the markup was invalid). The
  remaining time is now worked out on the server when the page is built (`DateTime::diff()`) and printed as text. It
  is a snapshot: it updates when the page is loaded again, not every 0.2 seconds.
- **Time zone:** the event time is read in the server's time zone (PHP's default), not the visitor's browser's.
- **No hard-coded German:** the German word "und" that the original hard-coded before the last part when the minutes were 1
  and in the "all zeros" text is gone; the word is always the `seperator` setting (default "and"), placed before the
  last unit shown.
- The "all zeros" text (when `Overtext` is empty) now follows the show settings and uses the singular/plural words
  properly; the original always showed every unit and used the singular "hour" with a plural count.
- The unit words are no longer written into a script, so a quote in one cannot break anything.
- Removed the `length` setting (the width of the original's text box); there is no box any more.
- The date and time settings are whole numbers with bounds (`int,LOW,HIGH`) instead of `floatrange`, so a fractional
  value can no longer be saved; the hour may now be 0 (the original range was 1 to 24).
- Added the entry guard, removed the closing `?>`, and read every setting as a string or number before using it.

## Limits on Resurrection
- A date that does not exist (day 31 in a 30-day month, hour 24, second 60) rolls over to the next period, as it did
  in the original.
- The install and uninstall messages are kept; the "updated" message only shows if the module was already active.

## Original
The unconverted module and its documentation: [`classic-lotgd/homecounter.php`](../../classic-lotgd/homecounter.php),
[`docs/modules/homecounter.md`](../../docs/modules/homecounter.md).
