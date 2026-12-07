# Age

`age.php` · **Category:** Stat Display · **Version:** 1.0b · **Author:** Lurch

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Adds "Age" under Vital Info in the character stats: the core `age` field (days played since the last dragon kill) plus
10. Players can hide it with their preference.

## Installing on Resurrection
1. Copy `age.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'age'` to `resurrection_bundled_modules()` and
   `'age' => '1.0b'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Preference | Description | Default |
|---|---|---|
| user_showspec | Do you wish for Age to be displayed (bool) | Yes |

## Changes from the original
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/age.php`](../../modules/age.php),
[`docs/modules/age.md`](../../docs/modules/age.md).
