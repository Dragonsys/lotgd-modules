# Find Gold II

`findgold2.php` · **Category:** Forest Specials · **Version:** 3.0 · **Author:** Robert, updated version of Eric Stevens Findgold

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A replacement for the core Find Gold forest event: the player finds between level × `mingold` and level × `maxgold`
gold, shown with one of ten random flavour texts (a corpse, an old chest, grateful travellers or a merchant and so
on). Logged in the debug log.

## Installing on Resurrection
1. Copy `findgold2.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'findgold2'` to `resurrection_bundled_modules()` and
   `'findgold2' => '3.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it. It is meant to be used instead of the
   bundled `findgold` module; deactivate that one, or gold finds double.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 0–50 | Minimum gold to find (multiplied by level) | 10 |
| maxgold | range 20–150 | Maximum gold to find (multiplied by level) | 50 |

No player preferences.

## Changes from the original
- Version raised from 2.0 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Robert, updated version of ...".
- The settings are read as integers, and the gold found is cast to an integer (`e_rand()` can return a float).

## Limits on Resurrection
- The `travel` event (chance 20) never fires: it belongs to the Cities module, which Resurrection does not have. The
  registration is kept because it is harmless; only the forest event runs.

## Original
The unconverted module and its documentation: [`modules/findgold2.php`](../../modules/findgold2.php),
[`docs/modules/findgold2.md`](../../docs/modules/findgold2.md).
