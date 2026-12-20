# Banked Gold Display

`bankedgold.php` · **Category:** Stat Display · **Version:** 2.0.2 · **Author:** Kurt P., fixes by SexyCook

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Banked Gold" line under Personal Info in the character stats, showing the player's bank balance (`goldinbank`)
rounded down; a negative value shows debt.

## Installing on Resurrection
1. Unzip `bankedgold.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `bankedgold.php` in `modules/` and this README in `docs/bankedgold/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `bankedgold` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'bankedgold'` to `resurrection_bundled_modules()` and
   `'bankedgold' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bankedgold/bankedgold.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 replaces the hook's one-case `switch` (with an empty `default`) by an `if` (a SonarQube finding). Behavior is unchanged. Nothing else changed from 2.0.1.
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/bankedgold.php`](../../classic-lotgd/bankedgold.php),
[`docs/modules/bankedgold.md`](../../docs/modules/bankedgold.md).
