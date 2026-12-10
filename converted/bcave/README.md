# Brimstone Cave

`bcave.php` · **Category:** Graveyard · **Version:** 2.0.1 · **Author:** Robert / Talisman

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A flavour location in the Shades with nine pointless activities to pass the time while dead: finger wrestling,
grabbing a shovel, flipping a coin, humming, picking up rocks, reading etchings on the walls and so on. Each prints a
short text; there are no rewards or costs. Three of the seven random etchings use the settings below.

## Installing on Resurrection
1. Copy `bcave.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `bcave` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'bcave'` to `resurrection_bundled_modules()` and
   `'bcave' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| who1 | First name written on the wall | string | Sir Robert of Camelot |
| who2 | Second name written on the wall | string | the Talisman |
| message | Your own message on the wall | string | tis a sad day to die |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/bcave/bcave.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- The page title was wrapped in `<font size='+1'>`, which the Content Security Policy rules out; it now uses
  `resurrection_presentation('larger')` / `resurrection_presentation('larger-end')`.

## Limits on Resurrection
- None known. The cave's pages change nothing, so they stay plain GET links.

## Original
The unconverted module and its documentation: [`modules/bcave.php`](../../modules/bcave.php),
[`docs/modules/bcave.md`](../../docs/modules/bcave.md).
