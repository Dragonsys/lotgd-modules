# GraveStones

`gravestones.php` · **Category:** Shades · **Version:** 2.0 · **Author:** ShadowRaven

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds **Places > Read Gravestones** in the Shades. The page shows one of 53 joke epitaphs at random; "Read another
gravestone" rolls again and "Return to Shades" goes back. No rewards or costs.

## Installing on Resurrection
1. Copy `gravestones.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'gravestones'` to `resurrection_bundled_modules()` and
   `'gravestones' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.
- Epitaph 35 held a Windows-1252 apostrophe (byte 0x92), which is not valid UTF-8; replaced with a plain `'`.
- Epitaph 18 was missing its closing `` `c `` (centring); added.
- Line endings changed from CRLF to LF.

## Limits on Resurrection
None known. The page changes nothing, so it needs no POST form.

## Original
The unconverted module and its documentation: [`modules/gravestones.php`](../../modules/gravestones.php),
[`docs/modules/gravestones.md`](../../docs/modules/gravestones.md).
