# Brambles

`brambles.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** LoneStrider of Legendgard

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A short, purely negative forest event with no choices: the player stumbles into a patch of brambles and thorns and
loses half their current hitpoints (rounded) and a tenth of their remaining forest fights (rounded). It cannot kill.

## Installing on Resurrection
1. Copy `brambles.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'brambles'` to `resurrection_bundled_modules()` and
   `'brambles' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 0.5 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The hitpoint and turn losses are whole numbers (`(int)round(...)`, PHP 8 float-to-int deprecation); the amounts are
  unchanged.

## Limits on Resurrection
None known. (The event sets `specialinc` but adds no links; the game's event handler clears it and shows the forest,
as in 1.1.2.)

## Original
The unconverted module and its documentation: [`modules/brambles.php`](../../modules/brambles.php),
[`docs/modules/brambles.md`](../../docs/modules/brambles.md).
