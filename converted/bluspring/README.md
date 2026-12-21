# Bluspring's Encounter

`bluspring.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event for players who have already challenged their master today. Once a day Bluspring offers a small contest
(chess, a drinking game, a spitting contest, a caber toss or dwarf tossing); if the player accepts and wins (by the set
chance, default 50%), they may challenge their master again today. Otherwise only a rustle in the bushes.

## Installing on Resurrection
1. Unzip `bluspring.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `bluspring.php` in `modules/` and this README in `docs/bluspring/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `bluspring` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'bluspring'` to `resurrection_bundled_modules()` and
   `'bluspring' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Chance (1-100) that the player wins and may fight their master again | 50 |

| Preference | Description | Default |
|---|---|---|
| seen | Has this player seen Bluspring today? (reset each new day) | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bluspring/bluspring.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The contest number from the link is read as an integer, and a missing or unknown number falls back to the first
  contest (chess) instead of reading an undefined array key (fatal on Resurrection). This only affects the name of the
  contest shown on a tampered or old link.
- The chance setting is cast to an integer before the comparison.

## Limits on Resurrection
- Bluspring is still called both "her" and "he" in the same text, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/bluspring.php`](../../classic-lotgd/bluspring.php),
[`docs/modules/bluspring.md`](../../docs/modules/bluspring.md).
