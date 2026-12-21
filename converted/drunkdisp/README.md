# Drunk Display

`drunkdisp.php` · **Category:** Stat Display · **Version:** 2.0.1 · **Author:** Hex

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds "Sobriety" under Extra Info in the character stats. The bundled drinks module's `drunkeness` value is divided by
10 and rounded (0-10) to pick one of eleven configurable texts, coloured green (0-3), yellow (4-6) or red (7+); a value
of -1 shows the `sober` text. Installing refuses if the drinks module is not installed.

## Installing on Resurrection
1. Unzip `drunkdisp.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `drunkdisp.php` in `modules/` and this README in `docs/drunkdisp/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `drunkdisp` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'drunkdisp'` to `resurrection_bundled_modules()` and
   `'drunkdisp' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Text shown for drunkenness | Default |
|---|---|---|
| sober | -1 | Stone Cold Sober |
| drunk0 | 0-4 | quite sober |
| drunk1 | 5-14 | barely buzzed |
| drunk2 | 15-24 | fairly buzzed |
| drunk3 | 25-34 | almost drunk |
| drunk4 | 35-44 | barely drunk |
| drunk5 | 45-54 | solidly drunk |
| drunk6 | 55-64 | sloshed |
| drunk7 | 65-74 | hammered |
| drunk8 | 75-84 | wasted |
| drunk9 | 85-94 | really wasted |
| drunk10 | 95-104 | nearly dead |

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/drunkdisp/drunkdisp.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- Read the drinks preference once, cast to an integer, and cast the rounded step to an integer (it was a float used
  to build a setting name).
- `drunkdisp_runevent()` returned an undefined `$args`; it now returns nothing. It is never called (the module registers
  no event).

## Limits on Resurrection
- Resurrection's drinks module stores `drunkeness` as a range of 0 to 100, so the `sober` (-1) text never shows, and
  the step never goes past `drunk10` (in 1.1.x a value over 104 showed an empty text).

## Original
The unconverted module and its documentation: [`classic-lotgd/drunkdisp.php`](../../classic-lotgd/drunkdisp.php),
[`docs/modules/drunkdisp.md`](../../docs/modules/drunkdisp.md).
