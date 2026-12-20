# Gem Giant

`gemgiant.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Jake Taft (Zanzaras)

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with no choices: a giant turns the player upside down and shakes them, taking `gemslost`% of their gems,
`goldlost`% of their gold (if `gianttakesgold` is on) and `turnslost` forest fights. A news line is posted. Players of
a giant race get their own version: mugged by a rival giant (`meangiant` on) or held up chatting with an old school
friend (`meangiant` off), losing only turns.

## Installing on Resurrection
1. Unzip `gemgiant.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gemgiant.php` in `modules/` and this README in `docs/gemgiant/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gemgiant` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gemgiant'` to `resurrection_bundled_modules()` and
   `'gemgiant' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| meangiant | Does the Gem Giant attack other giants | Yes |
| gianttakesgold | Will the Gem Giant take the player's gold | Yes |
| goldlost | Percentage of gold lost (10–100, step 10) | 50 |
| gemslost | Percentage of gems lost (10–100, step 10) | 50 |
| turnslost | Turns non-giants lose gathering their equipment; also the turns a giant loses chatting | 1 |

## Changes from the original
- Version raised from 1.11 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gemgiant/gemgiant.zip>). Nothing else changed from the tested 2.0.
- The file began with the short open tag `<?`; it is now `<?php`. Added the entry guard; dropped the closing `?>`.
- The settings are read as integers, and the gold and gems lost are cast to integers (`round()` returns a float).
- In the friendly-giant branch the turns lost are no longer taken below 0. Turns are an unsigned column: 1.1.2 on a
  non-strict MySQL stored a negative result as 0, but Resurrection's strict MariaDB refuses it and the page dies. The
  other branches already clamped gold, gems and turns at 0.

## Limits on Resurrection
- The giant branches check for the races "Storm Giant" and "Giant". Resurrection ships no such race (only Dwarf, Elf,
  Human and Troll), so every player gets the non-giant version unless you add a race module with one of those names.
  The `meangiant` setting then has no effect.
- As in the original, a giant player with `meangiant` on and `gianttakesgold` off is told they lost gems and turns, but
  nothing is taken; kept.
- As in the original, two lines in the "gold not taken" branch print a stray `4` before the gem count (a missing
  backtick in a colour code); kept.

## Original
The unconverted module and its documentation: [`classic-lotgd/gemgiant.php`](../../classic-lotgd/gemgiant.php),
[`docs/modules/gemgiant.md`](../../docs/modules/gemgiant.md).
