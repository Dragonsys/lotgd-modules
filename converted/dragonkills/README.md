# DragonKill Display

`dragonkills.php` · **Category:** Stat Display · **Version:** 1.0.1 · **Author:** Michael Tartre, modified by MarcTheSlayer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Players who turn on the preference see their dragon-kill count as "DragonKills" under Personal Info in the character
stats.

## Installing on Resurrection
1. Unzip `dragonkills.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dragonkills.php` in `modules/` and this README in `docs/dragonkills/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dragonkills` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dragonkills'` to `resurrection_bundled_modules()` and
   `'dragonkills' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Preference | Description | Default |
|---|---|---|
| showdks | Do you wish for DKs to be shown (bool) | No |

## Changes from the original
- Version raised from 0.3 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dragonkills/dragonkills.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard and removed the closing `?>`.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The player preference lost its `user_` prefix
  (`user_showdks` → `showdks`) and moved to the module's own page, `runmodule.php?module=dragonkills&op=options`: a POST form with a one-use
  action token, linked as "DragonKill display" under "Module Options" on Preferences. Installing or reinstalling the module
  moves each player's stored value to the new name.

## Limits on Resurrection
None known. (The author text keeps its colour codes, as the bundled `game_fivesix` does.)

## Original
The unconverted module and its documentation: [`classic-lotgd/dragonkills.php`](../../classic-lotgd/dragonkills.php),
[`docs/modules/dragonkills.md`](../../docs/modules/dragonkills.md).
