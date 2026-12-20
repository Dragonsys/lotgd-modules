# Wannabe Knight 1

`wannabe1.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-screen forest event with no choices: a "Wannabe Knight" attacks with his battle axe, the player's armor
protects them, and they fight him off until he runs away. The player gains 2% of their current experience.
(Wannabe Knight II is the follow-up event.)

## Installing on Resurrection
1. Unzip `wannabe1.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `wannabe1.php` in `modules/` and this README in `docs/wannabe1/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `wannabe1` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'wannabe1'` to `resurrection_bundled_modules()` and
   `'wannabe1' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/wannabe1/wannabe1.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The experience gained is cast to an integer after rounding (`round()` returns a float).
- The experience line began with `` ` ^ `` (a stray space), which printed as text; it is now `` `^ `` (yellow).

## Limits on Resurrection
None known. As in the original, a formatting typo (`` ` ^ ``) leaves the experience line uncoloured, and the event
sets `alive` to true, which changes nothing in the forest.

## Original
The unconverted module and its documentation: [`classic-lotgd/wannabe1.php`](../../classic-lotgd/wannabe1.php),
[`docs/modules/wannabe1.md`](../../docs/modules/wannabe1.md).
