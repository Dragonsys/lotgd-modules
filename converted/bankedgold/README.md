# Banked Gold Display

`bankedgold.php` · **Category:** Stat Display · **Version:** 2.0 · **Author:** Kurt P., fixes by SexyCook

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds a "Banked Gold" line under Personal Info in the character stats, showing the player's bank balance (`goldinbank`)
rounded down; a negative value shows debt.

## Installing on Resurrection
1. Copy `bankedgold.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'bankedgold'` to `resurrection_bundled_modules()` and
   `'bankedgold' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/bankedgold.php`](../../modules/bankedgold.php),
[`docs/modules/bankedgold.md`](../../docs/modules/bankedgold.md).
