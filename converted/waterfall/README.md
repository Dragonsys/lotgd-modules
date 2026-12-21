# Waterfall

`waterfall.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Kevin Kilgore with help from Jake Taft

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: a hidden trail leads to a waterfall. Following it, the player may get lost (lose a forest fight),
find a ledge behind the falls (1–2 gems; or slip and lose 25% of their hitpoints and 15% of their gold; or, 1 in 9,
fall to their death and lose all gold), or drink from the falls (heal to full; 1 in 6 also +1 maximum hitpoint; or
fall ill and lose a forest fight). The extra maximum hitpoints are kept across dragon kills if `carrydk` is on.

## Installing on Resurrection
1. Unzip `waterfall.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `waterfall.php` in `modules/` and this README in `docs/waterfall/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `waterfall` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'waterfall'` to `resurrection_bundled_modules()` and
   `'waterfall' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| carrydk | bool | Do max hitpoints gained carry across DKs? | Yes |

| Preference | Type | Description | Default |
|---|---|---|---|
| extrahps | int | How many extra hitpoints has the user gained? | (none, read as 0) |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/waterfall/waterfall.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The `extrahps` preference is read as an integer in the `hprecalc` hook and when it is raised (it has no default, so
  it can be empty, and `''` in arithmetic throws in PHP 8).
- The hitpoints and gold lost on the ledge are cast to integers after rounding (`round()` returns a float).

## Limits on Resurrection
- The drink text checks the `globalhp` module's `carrydk` setting when that module is active. Resurrection does not
  have `globalhp`, so the check is simply false; nothing breaks.

## Original
The unconverted module and its documentation: [`classic-lotgd/waterfall.php`](../../classic-lotgd/waterfall.php),
[`docs/modules/waterfall.md`](../../docs/modules/waterfall.md).
