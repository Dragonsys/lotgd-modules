# Confront

`confront.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Shannon Brown

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A short joke forest event: the player meets MightyE, the author of LoGD. If the player has more than one forest fight
left, half the time he ties them to a tree and they lose two forest fights. Otherwise he says hello and wanders off,
and one time in four hands over an extra forest fight. There are no choices.

## Installing on Resurrection
1. Copy `confront.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'confront'` to `resurrection_bundled_modules()` and
   `'confront' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>` at the end of the file.

## Limits on Resurrection
- The `travel` event (chance 100) never fires: it belongs to the Cities module, which Resurrection does not have. The
  registration is kept because it is harmless; only the forest event runs.

## Original
The unconverted module and its documentation: [`modules/confront.php`](../../modules/confront.php),
[`docs/modules/confront.md`](../../docs/modules/confront.md).
