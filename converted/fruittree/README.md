# Fruit Tree

`fruittree.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with no choices: the player finds a peach, pear or apple tree and eats some fruit. 60% of the time flies
follow them (two buffs: Fruit Fly, 40 rounds, defence x0.9; Annoying Fly, 50 rounds, attack x0.9); otherwise, if
wounded, they gain about 10% of their current hitpoints.

## Installing on Resurrection
1. Unzip `fruittree.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `fruittree.php` in `modules/` and this README in `docs/fruittree/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `fruittree` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'fruittree'` to `resurrection_bundled_modules()` and
   `'fruittree' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/fruittree/fruittree.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The hitpoint gain is rounded to a whole number (`(int)round(...)`); the original added a fraction, which 1.1.2's
  integer column rounded on save anyway, and which can raise fatal "implicit conversion from float" deprecations on
  PHP 8.

## Limits on Resurrection
- As in the original, the fruit pick `if ($randx==1 or 4)` is always true, so a peach comes up half the time; kept.
- As in the original, the hitpoint gain is not capped at maximum hitpoints; kept.
- `fruittree_dohook()` prints an "Un-Installing" line, but the module registers no hooks, so it is never called.

## Original
The unconverted module and its documentation: [`classic-lotgd/fruittree.php`](../../classic-lotgd/fruittree.php),
[`docs/modules/fruittree.md`](../../docs/modules/fruittree.md).
