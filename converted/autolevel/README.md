# Auto Level Up

`autolevel.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Thanatos, modified by MarcTheSlayer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An opt-in player preference that levels the character up automatically after a winning fight once they have enough
experience, instead of challenging their master at the training ground. For players who turn it on, the training
ground link is hidden in the village; after a victory below `levellimit`, if experience plus the fight's experience
reaches the next level, they gain a level (+1 level, +10 max HP and a full heal, +5 soul points, +1 attack, +1 defense,
+1 specialty use). Referral rewards are paid and companions level up as in core training.

## Installing on Resurrection
1. Unzip `autolevel.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `autolevel.php` in `modules/` and this README in `docs/autolevel/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `autolevel` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'autolevel'` to `resurrection_bundled_modules()` and
   `'autolevel' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| levellimit | Maximum level that can be gained | int | 15 |

| Preference | Description | Type | Default |
|---|---|---|---|
| autotrain | Level up automatically? | bool | No |

## Changes from the original
- Version raised from 1.0.2 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/autolevel/autolevel.zip>). Nothing else changed from the tested 2.0.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- The referral reward `UPDATE` now binds the award and the referrer's id as parameters instead of writing them into
  the SQL text.
- Added `require_once('lib/systemmail.php')` before the referral `systemmail()` call (the doc's Notes: it relied on
  core having loaded it).
- Cast `levellimit` to an integer; read the fight's experience as `$args['creatureexp'] ?? 0` (a fight whose foe has
  no `creatureexp` would have thrown an undefined-key error).
- Companion level-up reads `attackperlevel`, `defenseperlevel` and `maxhitpointsperlevel` with `?? 0`, as
  Resurrection's own training code does, and skips the loop if there is no companion list.
- The `training-victory` hook is now called with the defeated foe's data (`$args`) instead of no arguments, so a
  module handling that hook that reads its arguments (as for a master) does not throw on an empty array. Other
  modules see the forest foe where they would have seen nothing.
- Author colour codes kept; there was no HTML in the author text.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The player preference lost its `user_` prefix
  (`user_autotrain` → `autotrain`) and moved to the module's own page, `runmodule.php?module=autolevel&op=options`: a POST form with a one-use
  action token, linked as "Automatic level up" under "Module Options" on Preferences. Installing or reinstalling the module
  moves each player's stored value to the new name.

## Limits on Resurrection
- `battle-victory` fires once per defeated foe, and in any fight (module fights and PvP too), as in 1.1.2.
- The master can still come to the player through the game's auto-challenge in the village, as in 1.1.2.

## Original
The unconverted module and its documentation: [`classic-lotgd/autolevel.php`](../../classic-lotgd/autolevel.php),
[`docs/modules/autolevel.md`](../../docs/modules/autolevel.md).
