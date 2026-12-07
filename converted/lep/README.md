# Leprechaun

`lep.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert, Converted by: Arune

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A one-page forest event: the player comes across a leprechaun relieving himself and quietly takes some gold from his
unattended pot. The amount is random, between `mingold` and `maxgold` gold per player level (10 to 25 per level by
default), and is written to the debug log. There are no choices and no daily limit.

## Installing on Resurrection
1. Copy `lep.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'lep'` to `resurrection_bundled_modules()` and
   `'lep' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| mingold | Minimum gold to steal, per player level | range 1-100 | 10 |
| maxgold | Maximum gold to steal, per player level | range 5-200 (step 5) | 25 |

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Removed the `<br>` from the author text (author text is shown escaped); it now reads "Robert, Converted by: Arune".
- Cast `mingold` and `maxgold` to integers before multiplying by the level (a `''` setting is a TypeError in PHP 8).
- Cast the gold found to an integer: `e_rand()` returns a float when both bounds are equal, which would make the
  player's gold a float.

## Limits on Resurrection
- If `mingold` is set above `maxgold`, `e_rand()` swaps the bounds, as in the original.

## Original
The unconverted module and its documentation: [`modules/lep.php`](../../modules/lep.php),
[`docs/modules/lep.md`](../../docs/modules/lep.md).
