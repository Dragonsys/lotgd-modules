# Fallen Samurai II

`fallensam2.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Harry B and Kenny Chu

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A more generous variant of Fallen Samurai, with no choices: the player finds a dead samurai, takes level × `mingold`
to level × `maxgold` gold from his pouch, and reads his journal for +2 attack, +2 defence and +1000 experience.

## Installing on Resurrection
1. Unzip `fallensam2.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `fallensam2.php` in `modules/` and this README in `docs/fallensam2/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `fallensam2` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'fallensam2'` to `resurrection_bundled_modules()` and
   `'fallensam2' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 10–300 | Minimum gold to find (multiplied by level) | 10 |
| maxgold | range 100–1500 | Maximum gold to find (multiplied by level) | 100 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/fallensam2/fallensam2.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; line endings normalised to LF.
- The settings are read as integers, and the gold found is cast to an integer (`e_rand()` can return a float).
- The slider ranges were 200–300 and 800–1500, which the defaults (10 and 100) lie outside. Resurrection refuses a
  value outside its range, so the settings could not be saved as they stood. The lower bounds are lowered to the
  defaults (10 and 100); the defaults and upper bounds are unchanged, so the gold found is as before.

## Limits on Resurrection
- No limit on how often it fires: +2 attack, +2 defence and 1000 experience each time can unbalance a server (as in
  the original; stats reset at the next dragon kill).

## Original
The unconverted module and its documentation: [`classic-lotgd/fallensam2.php`](../../classic-lotgd/fallensam2.php),
[`docs/modules/fallensam2.md`](../../docs/modules/fallensam2.md).
