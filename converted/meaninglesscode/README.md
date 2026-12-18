# Hide Meaningless Appo Codes

`meaninglesscode.php` · **Category:** Commentary · **Version:** 1.0 · **Author:** dying

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Takes stray colour-code pairs out of chat lines when they are posted. A grave accent followed by a character that is not a
code (for example `` `9 `` or `` `z ``) disappears, so it cannot confuse the text; valid codes are kept. An optional setting keeps
only the colour codes and the grave accent itself.

## Installing on Resurrection
1. Copy `meaninglesscode.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'meaninglesscode'` to `resurrection_bundled_modules()` and
   `'meaninglesscode' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| colorandgraveonly | Strip all codes except colour codes and the grave accent | 0 |

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/meaninglesscode.php`](../../modules/meaninglesscode.php),
[`docs/modules/meaninglesscode.md`](../../docs/modules/meaninglesscode.md).
