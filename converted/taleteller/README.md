# Tale Teller

`taleteller.php` · **Category:** Gardens · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Flavour only: adds "Tale Teller" under "View" in the Gardens. Each visit tells one of 14 darkly twisted fairy-tale
summaries at random, with a link back to the Gardens. No game effects. Some tales contain mildly adult jokes.

## Installing on Resurrection
1. Copy `taleteller.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'taleteller'` to `resurrection_bundled_modules()` and
   `'taleteller' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/taleteller.php`](../../modules/taleteller.php),
[`docs/modules/taleteller.md`](../../docs/modules/taleteller.md).
