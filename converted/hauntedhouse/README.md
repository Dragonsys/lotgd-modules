# Haunted House

`hauntedhouse.php` · **Category:** Holidays|Halloween · **Version:** 1.0.1 · **Author:** KainStrider

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Halloween area off the village gates. A "Haunted House" link leads to an iron gate and into the house: a hall with a
chat area, an upstairs hallway, a cellar and a dead garden with its own chat area. The rooms link to the other Haunted
House modules: Casper's rock-paper-scissors in the cellar (`casperhh`), the trick-or-treat door upstairs
(`trickortreathh`), and the cemetery (`gravestoneshh`) and pumpkin patch (`pumpkinhouse`) in the garden. The house
itself has no costs or rewards; a room's link only shows while its module is active.

## Installing on Resurrection
1. Copy `hauntedhouse.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `hauntedhouse` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'hauntedhouse'` to `resurrection_bundled_modules()` and
   `'hauntedhouse' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

Install the room modules after it: `casperhh`, `pumpkinhouse` and `trickortreathh` need it, and `gravestoneshh`
works with or without it.

## Settings
None.

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/hauntedhouse/hauntedhouse.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard.
- The village hook is registered as `village` (it was `Village`).
- The links to the room modules only show while those modules are active, instead of leading to a module that isn't
  there.
- An empty or unknown `op` shows the gate instead of a page with no header.
- Typo fixed in the village text ("There is a very spooky looking ...").
