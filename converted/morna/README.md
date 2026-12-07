# Morna, a Sandeman W'woman

`morna.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Coding by Silverfox, text & Sandeman race by Ann Wilson

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event: the player comes across a young woman grooming a "black unicorn". Leaving does nothing. Attacking her
is instant death and the loss of all gold on hand, with a news line. Admiring the unicorn leads to an offer to spar:
sparring gives 25% of the player's current experience, declining gives 50 x level gold and 1 + level/2 gems; either
costs one forest turn.

## Installing on Resurrection
1. Copy `morna.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'morna'` to `resurrection_bundled_modules()` and
   `'morna' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`.
- The file was Windows-1252 text (curly apostrophes and dashes); it is now UTF-8, as the game's pages are. Invalid
  UTF-8 would have been dropped by the game's escaping.
- The author text had a `<br>` in it; it is now plain text on one line.
- `if ($op==depart)` compared with a bare constant name, which is an error on PHP 8, so the "Depart" choice crashed
  the page. It now compares with the string `"depart"` (the choice works again).
- The sparring reward and the gem gift are cast to integers (`round()` returns a float).
- The forest turn the spar and the gift cost is taken only if the player has one. Turns are an unsigned column:
  1.1.2 on a non-strict MySQL stored the original's -1 as 0, but strict MariaDB refuses it and the page dies.

## Limits on Resurrection
None known. (As in the original, the spar and the gift pages add no links, so the game clears the event and shows
the forest.)

## Original
The unconverted module and its documentation: [`modules/morna.php`](../../modules/morna.php),
[`docs/modules/morna.md`](../../docs/modules/morna.md).
