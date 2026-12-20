# Goblin Chest

`goblinchest.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: two goblins argue over a wooden chest. The player can open it or walk away. Opening it gives one of
six equally likely results: `gems` gems, 1 gold, a Dark Cloud debuff (10 rounds, defence x0.8, attack x0.9),
`mingold` gold, a bonk on the head (hitpoints x0.95) or `maxgold` gold.

## Installing on Resurrection
1. Unzip `goblinchest.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `goblinchest.php` in `modules/` and this README in `docs/goblinchest/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `goblinchest` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'goblinchest'` to `resurrection_bundled_modules()` and
   `'goblinchest' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| gems | Gems found in the chest (1–10) | 1 |
| mingold | "Minimum" gold in the chest (1–25) | 10 |
| maxgold | "Maximum" gold in the chest (5–100, step 5) | 25 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/goblinchest/goblinchest.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The settings are read as integers.
- The hitpoints after the bonk are cast to an integer (`round()` returns a float).

## Limits on Resurrection
- As in the original, "minimum" and "maximum" gold are two fixed results; no amount in between is rolled. Kept.

## Original
The unconverted module and its documentation: [`classic-lotgd/goblinchest.php`](../../classic-lotgd/goblinchest.php),
[`docs/modules/goblinchest.md`](../../docs/modules/goblinchest.md).
