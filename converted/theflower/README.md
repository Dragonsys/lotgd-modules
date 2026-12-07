# the Flower

`theflower.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A tiny forest event with no choices: the player finds a patch of wild flowers. A 1–100 roll at or below `percentage`
means they step in dragon dung and lose 1 charm (only if they have any); otherwise they pin a flower on their armor
and gain 1 charm.

## Installing on Resurrection
1. Copy `theflower.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'theflower'` to `resurrection_bundled_modules()` and
   `'theflower' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| percentage | range 10–100, step 2 | "Chance player gains or loses 1 charm" (in fact the chance of losing it) | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The `percentage` setting is read as an integer.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/theflower.php`](../../modules/theflower.php),
[`docs/modules/theflower.md`](../../docs/modules/theflower.md).
