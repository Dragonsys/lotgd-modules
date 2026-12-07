# Dragon Tracks

`dragontracks.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A one-screen flavour event in the forest (chance 25): the player finds fresh dragon tracks and fails to follow them.
60% of the time this costs one forest fight, but only if the player has at least two left; otherwise it is text only.

## Installing on Resurrection
1. Copy `dragontracks.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'dragontracks'` to `resurrection_bundled_modules()` and
   `'dragontracks' => '1.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.

## Limits on Resurrection
- None known.

## Original
The unconverted module and its documentation: [`modules/dragontracks.php`](../../modules/dragontracks.php),
[`docs/modules/dragontracks.md`](../../docs/modules/dragontracks.md).
