# GraveStones - Haunted House

`gravestoneshh.php` · **Category:** Shades · **Version:** 2.0 · **Author:** ShadowRaven - Edited by KainStrider

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Shows one of 64 joke epitaphs, picked at random, with a link to read another. Dead players reach it from the Shades
("Read Gravestones"); living players reach it from the cemetery in the Haunted House garden (`hauntedhouse`). It has no
game effect.

## Installing on Resurrection
1. Copy `gravestoneshh.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'gravestoneshh'` to `resurrection_bundled_modules()` and
   `'gravestoneshh' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- The way back depends on where the player is: dead players go back to the Shades; living players go back to the
  Haunted House garden, or to the village when `hauntedhouse` isn't active (that link was broken without it). The
  original chose by hitpoints instead of whether the player is alive.
- The Pillsbury Dough Boy epitaph gets its missing closing centre code.
