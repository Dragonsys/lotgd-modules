# Casper RPS Game - Haunted House

`casperhh.php` · **Category:** Haunted House · **Version:** 2.0.1 · **Author:** Robert - Incorporated and Edited by KainStrider

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Rock, paper, scissors against Casper the friendly ghost, in a room off the Haunted House cellar (`hauntedhouse`).
There are no stakes; wins and draws are announced in the news. Casper also explains the rules.

## Installing on Resurrection
Install and activate **Haunted House** (`hauntedhouse`) first.

1. Copy `casperhh.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `casperhh` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'casperhh'` to `resurrection_bundled_modules()` and
   `'casperhh' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/casperhh/casperhh.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Declares that it needs `hauntedhouse`, so the game won't install it alone.
- Removed the Shades hook, which did nothing (its link was commented out).
- An empty `op` now has a page header.
