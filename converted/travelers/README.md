# Travelers

`travelers.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert - Converted by: Arune

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A short forest event with no choices: the player kneels to drink at a sparkling stream, shares the water and some
tales of the thieves of Dwarf Village with another traveler, and walks away with 1 more charm point.

## Installing on Resurrection
1. Copy `travelers.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'travelers'` to `resurrection_bundled_modules()` and
   `'travelers' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.

## Limits on Resurrection
None known. (As in the original, the charm point is free and unlimited at event chance 100.)

## Original
The unconverted module and its documentation: [`modules/travelers.php`](../../modules/travelers.php),
[`docs/modules/travelers.md`](../../docs/modules/travelers.md).
