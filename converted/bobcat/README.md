# bobcat

`bobcat.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Gator, based on tutorial by Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-line forest event: a bobcat stalks the player, who drops a gem in the dirt while running away. The loss is
written to the debug log.

## Installing on Resurrection
1. Copy `bobcat.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `bobcat` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'bobcat'` to `resurrection_bundled_modules()` and
   `'bobcat' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bobcat/bobcat.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The author text had a line break in it; it is now on one line ("Gator, based on tutorial by Shannon Brown").
- The gem is taken only if the player has one. Gems are an unsigned column: 1.1.2 on a non-strict MySQL stored the
  original's -1 as 0, but Resurrection's strict MariaDB refuses a negative value and the page dies. A player with no
  gems still sees the message and keeps 0, as in 1.1.2.

## Limits on Resurrection
- The `travel` event registration (chance 20) is kept but never fires: travel events belong to the Cities module,
  which Resurrection does not have. It is harmless.

## Original
The unconverted module and its documentation: [`classic-lotgd/bobcat.php`](../../classic-lotgd/bobcat.php),
[`docs/modules/bobcat.md`](../../docs/modules/bobcat.md).
