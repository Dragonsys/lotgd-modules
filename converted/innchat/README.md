# Additional Inn Chat topics

`innchat.php` · **Category:** Inn · **Version:** 2.0 · **Author:** JT Traub (as a demo for Anpera)

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Adds more things for Cedrik to be heard talking about in the inn's opening text ("it's something about ..."): a random
other player or one of the masters, the Frequently Asked Questions, dwarf tossing, "YOU",
the village's name, today's weather and "the elementary discord of being". The name is looked up at most once every
15 minutes, and again after a dragon kill or a name change.

## Installing on Resurrection
1. Copy `innchat.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'innchat'` to `resurrection_bundled_modules()` and
   `'innchat' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None. There are no preferences either.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`. The file is now UTF-8 (the original was Latin-1).
- The name lookup uses bound parameters (the player's id is a `?` value) and `ORDER BY RAND()` in the query itself
  instead of a seeded `e_rand()` value pasted into the SQL. A missing row (no other player, no master) falls back to
  "loneliness in town" instead of reading a null.

## Limits on Resurrection
- None known. The `innchatter` hook fires from the inn's opening text, which Resurrection keeps.

## Original
The unconverted module and its documentation: [`modules/innchat.php`](../../modules/innchat.php),
[`docs/modules/innchat.md`](../../docs/modules/innchat.md).
