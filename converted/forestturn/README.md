# Forest Turn win/lose

`forestturn.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** JT Traub, based on code from 4winz

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A forest event with no choices. With the `percentgain` chance the player drinks from a warrior's wineskin and gains a
forest fight; otherwise a sleepy flower scent makes them nap and lose one (if they have any left).

## Installing on Resurrection
1. Copy `forestturn.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'forestturn'` to `resurrection_bundled_modules()` and
   `'forestturn' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| percentgain | Chance to gain a turn, otherwise lose one (0–100) | 55 |

## Changes from the original
- Added the entry guard; dropped the closing `?>`.
- The author text had an HTML line break (`<br>`), which would show escaped; it is now "JT Traub, based on code from
  4winz".
- The `percentgain` setting is read as an integer before it is compared.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/forestturn.php`](../../modules/forestturn.php),
[`docs/modules/forestturn.md`](../../docs/modules/forestturn.md).
