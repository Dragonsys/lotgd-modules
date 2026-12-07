# Holy Man

`holyman.php` · **Category:** Graveyard Specials · **Version:** 2.0 · **Author:** Shannon Brown

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A small graveyard event with no choices: while looking for souls to torment, the dead player meets a holy man who
repels them. Players with at least one dragon kill lose one grave fight (if they have any) and `favourloss` favour,
not below 0. Players with no dragon kills run away unharmed.

## Installing on Resurrection
1. Copy `holyman.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'holyman'` to `resurrection_bundled_modules()` and
   `'holyman' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| favourloss | Amount of favour to lose | range 1-30 | 20 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast the `favourloss` setting to an integer before comparing and subtracting (settings are strings).

## Limits on Resurrection
- None known.

## Original
The unconverted module and its documentation: [`modules/holyman.php`](../../modules/holyman.php),
[`docs/modules/holyman.md`](../../docs/modules/holyman.md).
