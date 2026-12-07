# Lose Gold

`losegold.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Kevin Hatfield - Arune

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event with no choices or settings: the player somehow drops all the gold they are carrying. Gold on hand is
set to 0 and the loss is written to the debug log; bank gold is not touched.

## Installing on Resurrection
1. Copy `losegold.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'losegold'` to `resurrection_bundled_modules()` and
   `'losegold' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None. No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; removed the closing `?>`. Nothing else needed changing.

## Limits on Resurrection
- None known. It always takes all carried gold at chance 100; lower its chance in the module's event settings if that
  is too harsh.

## Original
The unconverted module and its documentation: [`modules/losegold.php`](../../modules/losegold.php),
[`docs/modules/losegold.md`](../../docs/modules/losegold.md).
