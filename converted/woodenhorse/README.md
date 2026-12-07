# Wooden Horse

`woodenhorse.php` · **Category:** Gardens · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Flavour only: adds "Wooden Horse" under "View" in the Gardens. Sitting on the horse shows one of three random scenes
(villagers staring, a frowning girl, or two boys waiting their turn) and a "Get off horse" link back. No game effects.

## Installing on Resurrection
1. Copy `woodenhorse.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'woodenhorse'` to `resurrection_bundled_modules()` and
   `'woodenhorse' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/woodenhorse.php`](../../modules/woodenhorse.php),
[`docs/modules/woodenhorse.md`](../../docs/modules/woodenhorse.md).
