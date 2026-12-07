# Getting Lost

`gotlost.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Kevin Hatfield - Arune

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A one-line forest event with no choices: the player gets lost and loses one forest turn. The loss is logged in the
debug log.

## Installing on Resurrection
1. Copy `gotlost.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'gotlost'` to `resurrection_bundled_modules()` and
   `'gotlost' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`.
- The turn loss never takes turns below 0 (`turns` is unsigned, and strict MariaDB refuses -1, which killed the page).
  A player with no turns left loses nothing, which is what 1.1.2 on non-strict MySQL stored anyway.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/gotlost.php`](../../modules/gotlost.php),
[`docs/modules/gotlost.md`](../../docs/modules/gotlost.md).
