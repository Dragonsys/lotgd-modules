# Show Favours

`showfavors.php` · **Category:** Stats · **Version:** 2.0 · **Author:** Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
At the gypsy's tent (the seer who lets you talk to the dead) it adds the line "You also have N favours with Ramius",
naming the game's death overlord setting.

## Installing on Resurrection
1. Copy `showfavors.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'showfavors'` to `resurrection_bundled_modules()` and
   `'showfavors' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/showfavors.php`](../../modules/showfavors.php),
[`docs/modules/showfavors.md`](../../docs/modules/showfavors.md).
