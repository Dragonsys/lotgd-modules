# Superuser Link

`sulink.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Superuser" section with a "Superuser Grotto" link (key X) to the navigation of most pages for staff (any
staff flag except the minor ones that give no Grotto), except on the village, news, staff home and Shades pages. When
a staff page is opened it clears a stuck special event (`specialinc`), so a staff member caught in an event is freed.

## Installing on Resurrection
1. Copy `sulink.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `sulink` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'sulink'` to `resurrection_bundled_modules()` and
   `'sulink' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.11 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/sulink/sulink.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- **Bug fix (PHP 8):** a stuck `specialinc` was set to the number `0`. In PHP 8 `0 != ""` is true, and Resurrection's
  forest compares `specialinc === ''`, so `0` (or `"0"` once saved) would count as an event still running and lock the
  player out of the forest. It is now set to `""`, which is what the original meant.

## Limits on Resurrection
- The Grotto is Resurrection's "Staff home" (`superuser.php`); the link still goes there.
- Resurrection runs the `superuser` hook on every staff page (to build the staff navigation), not only on Staff home,
  so the stuck event is cleared when any staff page is opened.
- On staff pages that use the staff shell, the link shows under "This page".

## Original
The unconverted module and its documentation: [`classic-lotgd/sulink.php`](../../classic-lotgd/sulink.php),
[`docs/modules/sulink.md`](../../docs/modules/sulink.md).
