# Charm Display

`showcharm.php` · **Category:** Stat Display · **Version:** 2.0 · **Author:** Joshua Ecklund

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds a "Charm" line (in yellow) under "Vital Info" in the character stats, showing the player's exact charm value.
Nothing else.

## Installing on Resurrection
1. Copy `showcharm.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'showcharm'` to `resurrection_bundled_modules()` and
   `'showcharm' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.11 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.

## Limits on Resurrection
- None known. It shows the exact charm number, which the game normally keeps hidden.

## Original
The unconverted module and its documentation: [`modules/showcharm.php`](../../modules/showcharm.php),
[`docs/modules/showcharm.md`](../../docs/modules/showcharm.md).
