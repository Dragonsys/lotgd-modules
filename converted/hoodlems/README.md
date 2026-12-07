# Hoodlems

`hoodlems.php` · **Category:** Forest Specials · **Version:** 2.0 · **Author:** Fliquid

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A tiny forest event with no choices. With `percentage`% chance hoodlems drop from the trees and beat the player up,
costing 1 forest fight (if they have one); otherwise the player walks around them and gains 1 forest fight. Converted
by its author from the "Rabbit Hole" module; the text mentions unpaid drugs, which may not suit every server.

## Installing on Resurrection
1. Copy `hoodlems.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'hoodlems'` to `resurrection_bundled_modules()` and
   `'hoodlems' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| percentage | range 10–100, step 2 | Chance (%) the player loses 1 turn; otherwise gains 1 | 50 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and dropped the closing `?>`.
- The `percentage` setting is read as an integer.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/hoodlems.php`](../../modules/hoodlems.php),
[`docs/modules/hoodlems.md`](../../docs/modules/hoodlems.md).
