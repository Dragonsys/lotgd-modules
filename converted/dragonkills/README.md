# DragonKill Display

`dragonkills.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** Michael Tartre, modified by MarcTheSlayer

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Players who turn on the preference see their dragon-kill count as "DragonKills" under Personal Info in the character
stats.

## Installing on Resurrection
1. Copy `dragonkills.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'dragonkills'` to `resurrection_bundled_modules()` and
   `'dragonkills' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Preference | Description | Default |
|---|---|---|
| user_showdks | Do you wish for DKs to be shown (bool) | No |

## Changes from the original
- Version raised from 0.3 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
None known. (The author text keeps its colour codes, as the bundled `game_fivesix` does.)

## Original
The unconverted module and its documentation: [`modules/dragonkills.php`](../../modules/dragonkills.php),
[`docs/modules/dragonkills.md`](../../docs/modules/dragonkills.md).
