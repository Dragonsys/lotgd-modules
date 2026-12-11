# Strange Old Man in the Forest

`strangeoldman.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Christian Rutsch, Christoph Meyer, Thomas Kramer

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A forest event (weight 100), a German version of the core "old man in the forest" event. A strange old man either
whacks the player with an ugly stick (one charm point lost, or only a joke when the player has none), whacks them with
a pretty stick (one charm point gained), or is lost and asks to be walked back to the village. Walking him there costs
a forest fight and pays one charm point or one gem (50/50); leaving him has no effect. The text was translated from
German.

## Installing on Resurrection
1. Copy `strangeoldman.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'strangeoldman'` to `resurrection_bundled_modules()` and
   `'strangeoldman' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None. No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link (`core_module`) left blank, and "Converted by Eric Baugh" added to
  the author.
- Added the entry guard; dropped the closing `?>`.
- Translated every player-visible text (outputs and nav labels) from German into plain English, keeping the meaning,
  tone and colour codes. The module name "Alter Mann im Wald" is now "Strange Old Man in the Forest", distinct from
  the English core event's "Old Man" (`oldman`). The file is saved as UTF-8 (the original was Latin-1). The op values
  in the links (`walk`, `return`) and the debug log line are unchanged.
- Walking the old man home takes the forest fight only down to 0 (`turns` is unsigned; strict MariaDB refuses a
  negative value, and 1.1.2's MySQL stored 0 anyway).

## Limits on Resurrection
- Resurrection Enhanced bundles no old man event (its `modules/` has no `oldman`), so there is no clash of module
  name, settings or display name there. The English core `oldman` event (in the lotgd-modules repo) is the same idea;
  running both makes the old man turn up twice as often, so enable only one.
- Like the original, the first page's charm results happen at once; only the "lost old man" result asks a question.

## Original
The unconverted module and its documentation: [`modules/strangeoldman.php`](../../modules/strangeoldman.php),
[`docs/modules/strangeoldman.md`](../../docs/modules/strangeoldman.md).
