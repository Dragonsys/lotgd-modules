# Exodus Specialty

`exodus.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A pit at the edge of the village where Exodus teaches a player's specialty for gems and gold (gold is `goldcost` times
the player's level). Each lesson raises the player's skill in their specialty by 3 (which gives one more daily use
of it for every 3 points). A player may take the lesson `dktimes` times per dragon kill; the count is cleared when the
dragon is killed.

## Installing on Resurrection
1. Copy `exodus.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `exodus` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'exodus'` to `resurrection_bundled_modules()` and
   `'exodus' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| dktimes | Lessons per dragon kill | int | 3 |
| goldcost | Gold per level of the player | int | 100 |
| gemcost | Gems per lesson | int | 3 |
| mindk | Dragon kills needed before the pit shows | int | 0 |
| exodusloc | Where it is (village name) | string, 25 | the village's name |

| Preference | Description | Type | Default |
|---|---|---|---|
| times | Lessons taken this dragon kill | int | 0 |

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/exodus/exodus.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`. `exodusloc` was a `location` setting, which Resurrection refuses; it
  is now a `string` of 25 characters with the same default and follows a renamed village.
- **Accepting is a POST.** "Accept the Teachings" took the gold and the gems on a GET. It is now a button in a form with
  the game's one-use action token (scope `exodus-accept`); "Slowly Walk Back" stays a link (it changes nothing). A bare
  GET, or a form sent twice, takes nothing.
- The lesson runs in `resurrection_player_mutation()` with the module's and the specialty module's preference rows
  locked, and checks again what the page checked, in the original order: the gold, the gems, then the limit. The gems and
  gold can never go below 0.
- **A player with no specialty is no longer charged.** The original took the gold and gems and gave nothing; the pit
  now turns such a player back at the door, and a form pressed after the specialty is gone changes nothing.
- The original also ran `$b = $uses++`, which only handed back the old number and never added a use; removed. The
  lesson raises the specialty module's `skill` by 3 as before (the uses follow at the new day).
- The gold and gem prices are part of the form's token context, so a form from before a price change is refused.
- Every `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module, and the settings are read as
  whole numbers.

## Limits on Resurrection
- The skill is kept by the player's specialty module (the bundled Dark Arts, Mystical Powers and Thief Skills modules
  work); a specialty from a module that keeps no `skill` preference has nothing to raise.
- The new `uses` follow `skill` at the next new day (the specialty module's own rule), not at once.

## Original
The unconverted module and its documentation: [`modules/exodus.php`](../../modules/exodus.php),
[`docs/modules/exodus.md`](../../docs/modules/exodus.md).
