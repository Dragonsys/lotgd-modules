# Age

`age.php` · **Category:** Stat Display · **Version:** 2.0.1 · **Author:** Lurch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds "Age" under Vital Info in the character stats: the core `age` field (days played since the last dragon kill) plus
10. Players can hide it with their preference.

## Installing on Resurrection
1. Unzip `age.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `age.php` in
   `modules/` and this README in `docs/age/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `age` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'age'` to `resurrection_bundled_modules()` and
   `'age' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Preference | Description | Default |
|---|---|---|
| showspec | Do you wish for Age to be displayed (bool) | Yes |

## Changes from the original
- Version raised from 1.0b to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/age/age.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The player preference lost its `user_` prefix
  (`user_showspec` → `showspec`) and moved to the module's own page, `runmodule.php?module=age&op=options`: a POST form with a one-use
  action token, linked as "Age display" under "Module Options" on Preferences. Installing or reinstalling the module
  moves each player's stored value to the new name.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/age.php`](../../classic-lotgd/age.php),
[`docs/modules/age.md`](../../docs/modules/age.md).
