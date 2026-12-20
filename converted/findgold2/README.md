# Find Gold II

`findgold2.php` · **Category:** Forest Specials · **Version:** 3.0.1 · **Author:** Robert, updated version of Eric Stevens Findgold

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A replacement for the core Find Gold forest event: the player finds between level × `mingold` and level × `maxgold`
gold, shown with one of ten random flavour texts (a corpse, an old chest, grateful travellers or a merchant and so
on). Logged in the debug log.

## Installing on Resurrection
1. Unzip `findgold2.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `findgold2.php` in `modules/` and this README in `docs/findgold2/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `findgold2` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'findgold2'` to `resurrection_bundled_modules()` and
   `'findgold2' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. It is meant to
   be used instead of the
   bundled `findgold` module; deactivate that one, or gold finds double.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 0–50 | Minimum gold to find (multiplied by level) | 10 |
| maxgold | range 20–150 | Maximum gold to find (multiplied by level) | 50 |

No player preferences.

## Changes from the original
- Version raised from 2.0 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findgold2/findgold2.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Robert, updated version of ...".
- The settings are read as integers, and the gold found is cast to an integer (`e_rand()` can return a float).

## Limits on Resurrection
- The `travel` event (chance 20) never fires: it belongs to the Cities module, which Resurrection does not have. The
  registration is kept because it is harmless; only the forest event runs.

## Original
The unconverted module and its documentation: [`classic-lotgd/findgold2.php`](../../classic-lotgd/findgold2.php),
[`docs/modules/findgold2.md`](../../docs/modules/findgold2.md).
