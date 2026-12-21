# Drunkness Bar

`drnknsbar.php` · **Category:** Stat Display · **Version:** 2.0.1 · **Author:** Death Dragon, bug fixed by MarcTheSlayer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Drunkeness" line under Personal Info in the character stats, a word based on the bundled drinks module's
`drunkeness` preference: up to 5 Sober, 20 Buzzed, 40 Tipsy, 60 Drunk, 80 Sloshed, otherwise Hammered (values over 100
count as 100). Despite the name it shows a word, not a bar. Requires the drinks module (bundled with Resurrection,
version 1.1) installed and active.

## Installing on Resurrection
1. Unzip `drnknsbar.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `drnknsbar.php` in `modules/` and this README in `docs/drnknsbar/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `drnknsbar` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'drnknsbar'` to `resurrection_bundled_modules()` and
   `'drnknsbar' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/drnknsbar/drnknsbar.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- Cast the drinks module's `drunkeness` preference to an integer, so a missing or odd value always matches a step and
  never reads an undefined array key (fatal on Resurrection).
- Removed the `requires` entry (drinks 1.1). On Resurrection 1.1.0 the dragon point page clears the game's list of
  loaded modules wrongly (`$GLOBALS['injected_modules'] = []` in `lib/dragon_points.php`), and any module with a
  `requires` entry loaded later on that page stops it with a fatal warning ("Dragon Point allocation was not
  completed"), so no player could finish the new day after killing the dragon. This module is loaded there through
  `charstats`. The drinks module is bundled with Resurrection; without it the bar simply reads "Sober".

## Limits on Resurrection
None known. Resurrection's drinks module keeps the preference name `drunkeness` and declares it as a range of 0 to
100 (it caps a drink at 100).

## Original
The unconverted module and its documentation: [`classic-lotgd/drnknsbar.php`](../../classic-lotgd/drnknsbar.php),
[`docs/modules/drnknsbar.md`](../../docs/modules/drnknsbar.md).
