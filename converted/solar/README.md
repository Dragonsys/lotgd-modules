# Solar Eclipse

`solar.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A small forest event: a solar eclipse darkens the sky. Watching it, with at least 3 turns left, gives +2 turns (1 in
7), -2 turns (2 in 7), -1 turn (2 in 7) or +1 hitpoint (2 in 7); with fewer than 3 turns nothing happens. Walking on
makes the player stumble and lose 5 hitpoints.

## Installing on Resurrection
1. Copy `solar.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'solar'` to `resurrection_bundled_modules()` and
   `'solar' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.5 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; removed the closing `?>`.

## Limits on Resurrection
None known. As in the original, the 5 hitpoints lost for walking on can leave a player at 0 or fewer hitpoints
without dying (hitpoints is a signed column, so this does not stop the page). The turn losses only happen with 3 or
more turns, so turns never go below 0.

## Original
The unconverted module and its documentation: [`modules/solar.php`](../../modules/solar.php),
[`docs/modules/solar.md`](../../docs/modules/solar.md).
