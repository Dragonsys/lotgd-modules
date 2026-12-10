# Casper RPS Game - Haunted House

`casperhh.php` · **Category:** Haunted House · **Version:** 2.0 · **Author:** Robert - Incorporated and Edited by KainStrider

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Rock, paper, scissors against Casper the friendly ghost, in a room off the Haunted House cellar (`hauntedhouse`).
There are no stakes; wins and draws are announced in the news. Casper also explains the rules.

## Installing on Resurrection
Install and activate **Haunted House** (`hauntedhouse`) first.

1. Copy `casperhh.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'casperhh'` to `resurrection_bundled_modules()` and
   `'casperhh' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Declares that it needs `hauntedhouse`, so the game won't install it alone.
- Removed the Shades hook, which did nothing (its link was commented out).
- An empty `op` now has a page header.
