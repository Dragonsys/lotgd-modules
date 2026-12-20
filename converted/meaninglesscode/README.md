# Hide Meaningless Appo Codes

`meaninglesscode.php` · **Category:** Commentary · **Version:** 1.0.1 · **Author:** dying

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Takes stray colour-code pairs out of chat lines when they are posted. A grave accent followed by a character that is not a
code (for example `` `9 `` or `` `z ``) disappears, so it cannot confuse the text; valid codes are kept. An optional setting keeps
only the colour codes and the grave accent itself.

## Installing on Resurrection
1. Unzip `meaninglesscode.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `meaninglesscode.php` in `modules/` and this README in `docs/meaninglesscode/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `meaninglesscode` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'meaninglesscode'` to `resurrection_bundled_modules()` and
   `'meaninglesscode' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| colorandgraveonly | Strip all codes except colour codes and the grave accent | 0 |

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/meaninglesscode/meaninglesscode.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard and removed the closing `?>`.
- `$string{$i}` (curly-brace string offsets, removed in PHP 8) is gone. A single pattern now walks the line: a grave accent
  and the character after it stay when the pair is a code; otherwise both go. A grave accent at the very end, or before a
  character outside ASCII, goes alone, so no half of a multi-byte character is cut off.
- The list of codes includes `h` (the game has it).
- The module name is given to the setting lookup.

## Limits on Resurrection
- It only changes lines as they are posted; lines already posted are not cleaned.
- The game has its own limit on the number of colours in a line (`maxcolors`); this module does not change it.

## Original
The unconverted module and its documentation: [`classic-lotgd/meaninglesscode.php`](../../classic-lotgd/meaninglesscode.php),
[`docs/modules/meaninglesscode.md`](../../docs/modules/meaninglesscode.md).
