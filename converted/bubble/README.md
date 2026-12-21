# Bubble

`bubble.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Kalazaar

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A mostly harmful forest event based on the "bubbles of evil" from the Wheel of Time books. On a 1-13 roll the player
escapes unharmed (4 in 13), loses 10% of their experience (6 in 13), has their remaining forest fights cut to 5 if they
had 6 or more (1 in 13), or loses all their gold and 10% of their gems (2 in 13). Every outcome adds a news line and
returns the player to the forest.

## Installing on Resurrection
1. Unzip `bubble.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `bubble.php` in
   `modules/` and this README in `docs/bubble/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `bubble` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'bubble'` to `resurrection_bundled_modules()` and
   `'bubble' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bubble/bubble.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Renamed the module info key `ver` to `version` (Resurrection needs a version).
- `$op==httpget('op')` was a comparison on an undefined variable (a fatal notice on Resurrection); now an assignment.
  The event still runs on its first page as before.
- The experience loss and the gem loss are rounded to whole numbers (`(int)round(...)`); the original left fractions
  (an implicit float-to-int conversion when saved, and fractional experience shown to the player).

## Limits on Resurrection
- The rounding can differ by one from what the original stored for odd amounts (the original's fraction was
  truncated or rounded by the database on save).

## Original
The unconverted module and its documentation: [`classic-lotgd/bubble.php`](../../classic-lotgd/bubble.php),
[`docs/modules/bubble.md`](../../docs/modules/bubble.md).
