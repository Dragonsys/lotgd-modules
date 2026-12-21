# Critter

`critter.php` · **Category:** Forest Specials · **Version:** 1.0.1 · **Author:** Rowne-Wuff Mastaile

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A short forest event with no choices: a shifting, many-coloured "Wolf" appears. If the player's experience is not above
a random number up to `critterrnd`, it ignores them. Otherwise, with a 1 in `critteresc` chance the player sees through
its illusion and runs, gaining a third of the hit-point boost; else they pass out, lose a share of their experience,
and wake with extra hit points and some gems.

## Installing on Resurrection
1. Unzip `critter.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `critter.php`
   in `modules/` and this README in `docs/critter/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `critter` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'critter'` to `resurrection_bundled_modules()` and
   `'critter' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| critterexp | Experience cost (fraction of current experience) | floatrange 0-1, step 0.05 | 0.3 |
| critterhit | Temporary hit point boost (fraction of max hit points) | floatrange 0-5, step 0.05 | 0.8 |
| crittergem | Gems found (× level) | floatrange 0-5, step 0.05 | 0.2 |
| critterrnd | Only affects players with experience above a random 1–N | int | 600 |
| critteresc | Player has a 1 in N chance of escaping | int | 10 |

## Changes from the original
- Version raised from 0.3 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/critter/critter.zip>). Nothing else changed from the tested 1.0.
- Replaced the short open tag `<?` with `<?php` and added the entry guard.
- Dropped the closing `?>` at the end of the file.
- `critterexp`, `critterhit` and `crittergem` were declared `int` with fractional defaults, which do not fit the type
  (and would have been rounded to whole numbers on save). They are now `floatrange` settings with the same defaults.
- Cast the settings to numbers (`(int)` / `(float)`) before arithmetic (settings are strings).
- The Wolf's random colour was `` `1 ``-`` `9 ``; `` `8 `` and `` `9 `` are not colours and printed as text, so it is now `` `1 ``-`` `7 ``.
- Cast the experience lost, hit points gained and gems found to integers after `round()` (PHP 8 float-to-int
  deprecation when stored).
- The experience loss keeps experience at 0 or more (`max(0, ...)`): `experience` is unsigned and strict MariaDB refuses a negative value.
- The settings' labels used `` `n `` for line breaks, which Resurrection's settings page shows as text; they are
  now spaces.

## Limits on Resurrection
- None known. There is still no daily limit (as in the original).

## Original
The unconverted module and its documentation: [`classic-lotgd/critter.php`](../../classic-lotgd/critter.php),
[`docs/modules/critter.md`](../../docs/modules/critter.md).
