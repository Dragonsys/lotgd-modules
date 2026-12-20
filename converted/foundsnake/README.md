# Found Snake

`foundsnake.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with no choices: a startled snake bites the player, who loses 5% to 35% of their current hitpoints
depending on the kind of snake.

## Installing on Resurrection
1. Unzip `foundsnake.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `foundsnake.php` in `modules/` and this README in `docs/foundsnake/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `foundsnake` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'foundsnake'` to `resurrection_bundled_modules()` and
   `'foundsnake' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/foundsnake/foundsnake.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The hitpoints after a bite are rounded to a whole number (`(int)round(...)`). The original left a fraction in the
  player's hitpoints, which the integer column rounded on save in 1.1.2 anyway; on PHP 8 a fractional hitpoint value
  can raise "implicit conversion from float" deprecations elsewhere, which Resurrection treats as fatal.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/foundsnake.php`](../../classic-lotgd/foundsnake.php),
[`docs/modules/foundsnake.md`](../../docs/modules/foundsnake.md).
