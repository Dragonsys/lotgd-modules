# Additional Inn Chat topics

`innchat.php` · **Category:** Inn · **Version:** 2.0.1 · **Author:** JT Traub (as a demo for Anpera)

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds more things for Cedrik to be heard talking about in the inn's opening text ("it's something about ..."): a random
other player or one of the masters, the Frequently Asked Questions, dwarf tossing, "YOU",
the village's name, today's weather and "the elementary discord of being". The name is looked up at most once every
15 minutes, and again after a dragon kill or a name change.

## Installing on Resurrection
1. Unzip `innchat.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `innchat.php`
   in `modules/` and this README in `docs/innchat/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `innchat` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'innchat'` to `resurrection_bundled_modules()` and
   `'innchat' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None. There are no preferences either.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/innchat/innchat.zip>). Nothing else changed from the tested 2.0.
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`. The file is now UTF-8 (the original was Latin-1).
- The name lookup uses bound parameters (the player's id is a `?` value) and `ORDER BY RAND()` in the query itself
  instead of a seeded `e_rand()` value pasted into the SQL. A missing row (no other player, no master) falls back to
  "loneliness in town" instead of reading a null.

## Limits on Resurrection
- None known. The `innchatter` hook fires from the inn's opening text, which Resurrection keeps.

## Original
The unconverted module and its documentation: [`classic-lotgd/innchat.php`](../../classic-lotgd/innchat.php),
[`docs/modules/innchat.md`](../../docs/modules/innchat.md).
