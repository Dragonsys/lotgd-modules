# Find Gold III

`findgold3.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert, based on Eric Stevens Findgold

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An additional (not replacement) find-gold forest event: the player finds between level × `mingold` and level ×
`maxgold` gold, shown with one of twelve flavour texts, mostly small rewards for helping someone (escorting a lost
boy, scaring off a bandit, teaching a farm boy and so on). Logged in the debug log.

## Installing on Resurrection
1. Unzip `findgold3.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `findgold3.php` in `modules/` and this README in `docs/findgold3/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `findgold3` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'findgold3'` to `resurrection_bundled_modules()` and
   `'findgold3' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 0–50 | Minimum gold to find (multiplied by level) | 10 |
| maxgold | range 20–150 | Maximum gold to find (multiplied by level) | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findgold3/findgold3.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Robert, based on ...".
- The settings are read as integers, and the gold found is cast to an integer (`e_rand()` can return a float).

## Limits on Resurrection
- The `travel` event (chance 20) never fires: it belongs to the Cities module, which Resurrection does not have. The
  registration is kept because it is harmless; only the forest event runs.
- It runs alongside the bundled `findgold` (or `findgold2`), so players find gold more often (as intended).

## Original
The unconverted module and its documentation: [`classic-lotgd/findgold3.php`](../../classic-lotgd/findgold3.php),
[`docs/modules/findgold3.md`](../../docs/modules/findgold3.md).
