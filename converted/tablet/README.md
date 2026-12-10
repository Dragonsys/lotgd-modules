# the Tablet

`tablet.php` · **Category:** Gardens · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Flavour only: "the Tablet" under "View" in the gardens shows a memorial stone tablet dedicated to the fallen heroes of a
city (the `village` setting) who died to the Green Dragon, with a link back to the gardens. No game effects.

## Installing on Resurrection
1. Copy `tablet.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `tablet` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'tablet'` to `resurrection_bundled_modules()` and
   `'tablet' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| village | string | What is the name of city the tablet is dedicated to? | the game's village name (`villagename`) |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/tablet/tablet.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The `village` setting's type was `location` (a select of the Cities module's places), which Resurrection does not
  support and which would make the module unconfigurable. It is now a plain `string` (text box) with the same default.
- The setting is read as a string before it is printed.

## Limits on Resurrection
- The `village` setting is free text now, not a list of places; type the city name. As before, it does not follow a
  later rename of the village.

## Original
The unconverted module and its documentation: [`modules/tablet.php`](../../modules/tablet.php),
[`docs/modules/tablet.md`](../../docs/modules/tablet.md).
