# Garden Sounds

`gardensounds.php` · **Category:** Garden · **Version:** 2.0 · **Author:** WebPixie

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds an occasional ambient line to the gardens page: each time the gardens load there is a `howoften` percent chance of
one of ten lines (a bird, the wind, a squirrel, children playing and so on), picked at random. Purely cosmetic: no
choices, costs or effects.

## Installing on Resurrection
1. Copy `gardensounds.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'gardensounds'` to `resurrection_bundled_modules()` and
   `'gardensounds' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| howoften | int | Percent chance to show a garden line | 30 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The `howoften` setting is read as an integer before it is compared (PHP 8 comparison of a possibly empty string).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/gardensounds.php`](../../modules/gardensounds.php),
[`docs/modules/gardensounds.md`](../../docs/modules/gardensounds.md).
