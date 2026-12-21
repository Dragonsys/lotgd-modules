# Garden Sounds

`gardensounds.php` · **Category:** Garden · **Version:** 2.0.1 · **Author:** WebPixie

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds an occasional ambient line to the gardens page: each time the gardens load there is a `howoften` percent chance of
one of ten lines (a bird, the wind, a squirrel, children playing and so on), picked at random. Purely cosmetic: no
choices, costs or effects.

## Installing on Resurrection
1. Unzip `gardensounds.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gardensounds.php` in `modules/` and this README in `docs/gardensounds/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gardensounds` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gardensounds'` to `resurrection_bundled_modules()` and
   `'gardensounds' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| howoften | int | Percent chance to show a garden line | 30 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gardensounds/gardensounds.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The `howoften` setting is read as an integer before it is compared (PHP 8 comparison of a possibly empty string).

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/gardensounds.php`](../../classic-lotgd/gardensounds.php),
[`docs/modules/gardensounds.md`](../../docs/modules/gardensounds.md).
