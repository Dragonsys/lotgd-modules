# Grave Gem

`gravegem.php` · **Category:** Graveyard Specials · **Version:** 2.0 · **Author:** Harry Balzitch

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A graveyard special event for dead players. The player spots shiny stones on the ground and picks up 6 gems.
There is no choice, no cost and no cooldown beyond how often graveyard events fire.

## Installing on Resurrection
1. Copy `gravegem.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'gravegem'` to `resurrection_bundled_modules()` and
   `'gravegem' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.

## Limits on Resurrection
- Graveyard events only fire when the game's `gravechance` setting is above 0 (it defaults to 0); this was also true in 1.1.2.
- The fixed 6-gem reward is unchanged and generous (see the doc's Notes).

## Original
The unconverted module and its documentation: [`modules/gravegem.php`](../../modules/gravegem.php),
[`docs/modules/gravegem.md`](../../docs/modules/gravegem.md).
