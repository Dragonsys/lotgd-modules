# Soul Gems

`soulgem.php` · **Category:** Graveyard Specials · **Version:** 2.0 · **Author:** JT Traub

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A small graveyard event for dead players: they find a glowing red gem, which gives one extra grave fight (torment)
and 1 to 5 favor with the death overlord. There are no choices and the event is one page.

## Installing on Resurrection
1. Copy `soulgem.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'soulgem'` to `resurrection_bundled_modules()` and
   `'soulgem' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.

## Limits on Resurrection
- The graveyard only runs events when the game's graveyard event chance is above 0.

## Original
The unconverted module and its documentation: [`modules/soulgem.php`](../../modules/soulgem.php),
[`docs/modules/soulgem.md`](../../docs/modules/soulgem.md).
