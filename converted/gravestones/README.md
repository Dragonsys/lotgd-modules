# GraveStones

`gravestones.php` · **Category:** Shades · **Version:** 2.0.1 · **Author:** ShadowRaven

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds **Places > Read Gravestones** in the Shades. The page shows one of 53 joke epitaphs at random; "Read another
gravestone" rolls again and "Return to Shades" goes back. No rewards or costs.

## Installing on Resurrection
1. Copy `gravestones.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gravestones` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gravestones'` to `resurrection_bundled_modules()` and
   `'gravestones' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gravestones/gravestones.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- Epitaph 35 held a Windows-1252 apostrophe (byte 0x92), which is not valid UTF-8; replaced with a plain `'`.
- Epitaph 18 was missing its closing `` `c `` (centring); added.
- Line endings changed from CRLF to LF.

## Limits on Resurrection
None known. The page changes nothing, so it needs no POST form.

## Original
The unconverted module and its documentation: [`modules/gravestones.php`](../../modules/gravestones.php),
[`docs/modules/gravestones.md`](../../docs/modules/gravestones.md).
