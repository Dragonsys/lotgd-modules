# Found Snake

`foundsnake.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event with no choices: a startled snake bites the player, who loses 5% to 35% of their current hitpoints
depending on the kind of snake.

## Installing on Resurrection
1. Copy `foundsnake.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'foundsnake'` to `resurrection_bundled_modules()` and
   `'foundsnake' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The hitpoints after a bite are rounded to a whole number (`(int)round(...)`). The original left a fraction in the
  player's hitpoints, which the integer column rounded on save in 1.1.2 anyway; on PHP 8 a fractional hitpoint value
  can raise "implicit conversion from float" deprecations elsewhere, which Resurrection treats as fatal.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/foundsnake.php`](../../modules/foundsnake.php),
[`docs/modules/foundsnake.md`](../../docs/modules/foundsnake.md).
