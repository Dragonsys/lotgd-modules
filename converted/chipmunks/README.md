# Chipmunks

`chipmunks.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-screen joke event in the forest and the village: a chipmunk jumps out of the player's pocket with up to 104
gold (never more than the player carries). The amount is added to the player's `goldstolen` preference. A player
with no gold loses nothing. There are no choices; the event ends at once.

## Installing on Resurrection
1. Copy `chipmunks.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `chipmunks` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'chipmunks'` to `resurrection_bundled_modules()` and
   `'chipmunks' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
No settings.

| Preference | Type | Description | Default |
|---|---|---|---|
| goldstolen | int | Gold caught from that user | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/chipmunks/chipmunks.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The gold taken is cast to an integer instead of being formatted with `number_format()` (which returns a string;
  the amount is at most 104, so it never had a thousands separator).
- The "no cash" line passed the undefined `$gold` to `output()`, which throws on PHP 8; the extra argument is removed.

## Limits on Resurrection
- The event's chance is 100 in both the forest and the village, which is high; the author meant it as an April Fool
  joke ("Lirpa Loof"), so you may want to activate it only for a day.
- The `continue` step ("Lirpa Loof!") is unreachable, as in the original (its link is commented out).

## Original
The unconverted module and its documentation: [`classic-lotgd/chipmunks.php`](../../classic-lotgd/chipmunks.php),
[`docs/modules/chipmunks.md`](../../docs/modules/chipmunks.md).
