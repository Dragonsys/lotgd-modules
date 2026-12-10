# Displays Gold in Bank Stat

`goldbank.php` · **Category:** Stat Display · **Version:** 2.0 · **Author:** Frederic Hutow

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Shows the player's bank balance in brackets after their gold under Personal Info in the character stats, e.g.
`120 (5000)`. Nothing is added for dead players or for a bank balance of 0 or less.

## Installing on Resurrection
1. Copy `goldbank.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'goldbank'` to `resurrection_bundled_modules()` and
   `'goldbank' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
- Resurrection's character panel is drawn from the stats rows; check that the changed Gold row shows the bracketed
  balance there.

## Original
The unconverted module and its documentation: [`modules/goldbank.php`](../../modules/goldbank.php),
[`docs/modules/goldbank.md`](../../docs/modules/goldbank.md).
