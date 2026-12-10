# Another Place In The Shades

`shadestalk.php` · **Category:** Shades · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a second chat room for the dead, "The Mourning Cemetery". The Shades get a "The Mourning Cemetery" link under
Places; the page shows a short description and a commentary area (section `shadestalk-mourning`, 30 lines, verb
"mourns") with a link back to the Shades.

## Installing on Resurrection
1. Copy `shadestalk.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `shadestalk` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'shadestalk'` to `resurrection_bundled_modules()` and
   `'shadestalk' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/shadestalk/shadestalk.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Removed the empty settings section (a title and no settings). On Resurrection a settings page with nothing to save answers its Save with "Invalid or stale settings".
- The Shinobi Legends wording "Other fellow deceased shinobi gather around you..." now reads "Other fellow deceased
  warriors gather around you...".

## Limits on Resurrection
- Posting goes through the game's own comment form (`addcommentary()` / `commentdisplay()`), which already does the
  POST, CSRF check and comment rate limit; the module needs no form of its own.
- The section is not added to the Moderation list (no `moderate` hook, as in the original); moderators see its
  comments in the general commentary view under the key `shadestalk-mourning`.
- As in the original, the page does not check that the player is dead; it is only offered from the Shades.

## Original
The unconverted module and its documentation: [`modules/shadestalk.php`](../../modules/shadestalk.php),
[`docs/modules/shadestalk.md`](../../docs/modules/shadestalk.md).
