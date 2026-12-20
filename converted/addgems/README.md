# Add Gems module

`addgems.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-off giveaway: on each player's first new day after the module is activated they get 2 gems and a boxed message
thanking players for their Child's Play donations "during November" (written for a 2004 charity drive). The player is
then flagged and never gets the bonus again. The amount and the text are hard-coded; edit the source to reuse it.

## Installing on Resurrection
1. Copy `addgems.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `addgems` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'addgems'` to `resurrection_bundled_modules()` and
   `'addgems' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Preference | Description | Default |
|---|---|---|
| gotgems | Has the player received their gems yet? (bool) | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/addgems/addgems.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The `gotgems` pref is cast to an integer before `== 0` (in PHP 8 an empty string no longer equals 0, so a player
  whose pref read back empty would have been skipped).

## Limits on Resurrection
- None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/addgems.php`](../../classic-lotgd/addgems.php),
[`docs/modules/addgems.md`](../../docs/modules/addgems.md).
