# Magic Clown Chest

`clownchest.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with a charm-locked chest. The player guesses the charm (Poison, Explosion or Decrepify) or leaves. A
guess may release a clown instead, who offers a red box (a +1 weapon upgrade, or some gold) or a yellow box (a +1
armor upgrade, or some gold). Otherwise the chest either gives a reward (charm, a gem, a full heal or favor with
Ramius) or springs the guessed trap: a poison cloud, an explosion that leaves 1 hitpoint, or a weakening charm.

## Installing on Resurrection
1. Unzip `clownchest.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `clownchest.php` in `modules/` and this README in `docs/clownchest/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `clownchest` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'clownchest'` to `resurrection_bundled_modules()` and
   `'clownchest' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| success | Rate of success (%) | 40 |
| clown | Rate that the clown shows up (%) | 25 |

No preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clownchest/clownchest.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The two settings are cast to integers before they are compared.
- The " +" added to the weapon or armor name is cut to the column's 50 characters (`mb_substr`). 1.1.2 on a non-strict
  MySQL cut a too-long name silently; Resurrection's strict MariaDB refuses it and the page dies. Names shorter than
  49 characters are unchanged.

## Limits on Resurrection
- The success roll is still `e_rand(1,100) < success`, so the real odds are one point lower than the setting (as in the
  original).

## Original
The unconverted module and its documentation: [`classic-lotgd/clownchest.php`](../../classic-lotgd/clownchest.php),
[`docs/modules/clownchest.md`](../../docs/modules/clownchest.md).
