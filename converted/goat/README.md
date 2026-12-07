# Forest Goat

`goat.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event with no choices: the player naps in an abandoned house and wakes to a goat nibbling their shoes. The
goat follows them as a 40-round buff that only shows a message (it changes no stats).

## Installing on Resurrection
1. Copy `goat.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'goat'` to `resurrection_bundled_modules()` and
   `'goat' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- Nothing else needed changing.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/goat.php`](../../modules/goat.php),
[`docs/modules/goat.md`](../../docs/modules/goat.md).
