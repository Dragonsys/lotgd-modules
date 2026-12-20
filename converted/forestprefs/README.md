# Forest Preferences

`forestprefs.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Thanatos

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Server-wide tuning of the forest. It can multiply the gold, experience, hit points, attack and defense of forest
creatures, add a bonus scaled to the player's own stats, give extra forest fights each new day, make creatures
weaker for players with no dragon kills ("Farmy Protection", on by default), and optionally level players up by
experience alone ("AutoTrain") so they never have to fight their master.

## Installing on Resurrection
1. Unzip `forestprefs.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `forestprefs.php` in `modules/` and this README in `docs/forestprefs/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `forestprefs` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'forestprefs'` to `resurrection_bundled_modules()` and
   `'forestprefs' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. Then open the module's settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| expmult | Multiply the creature's experience by (0 to 100) | 1 |
| goldmult | Multiply the creature's gold by (0 to 100) | 1 |
| creaturehp | Creature hit points multiplier (0 to 100) | 1 |
| creatureatk | Creature attack multiplier (0 to 100) | 1 |
| creaturedef | Creature defense multiplier (0 to 100) | 1 |
| hpmod | Hit point bonus, times the player's maximum hit points (-100 to 100) | 0 |
| atkmod | Attack bonus, times the player's attack (-100 to 100) | 0 |
| defmod | Defense bonus, times the player's defense (-100 to 100) | 0 |
| addturns | Additional forest fights each new day (0 to 1000) | 0 |
| prot | Farmy Protection: a player with no dragon kills meets creatures with half the hit points and 70 percent of the attack and defense; the multipliers above are then not applied | Yes |
| autotrain | AutoTrain: hide the training grounds link; a won forest fight that brings the player enough experience gives the next level | No |
| levellimit | The highest level AutoTrain gives (1 to 100) | 15 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestprefs/forestprefs.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The decimal settings used the `float` setting type, which Resurrection does not offer; they are now ranges with a
  step of 0.01 so a bad value cannot be saved. The count settings are whole numbers with limits.
- Every setting is cast to a number before it is used, and each result is rounded to a whole number and kept in
  range: a creature keeps at least one hit point and never gets a negative attack, defense, gold or experience (the
  forest refuses such a creature).
- AutoTrain gives a level only after a won forest fight. The original gave the level after any won battle, including
  a graveyard fight won by a dead player.
- The old commented-out code (a flawless-fights preference) is removed.

## Limits on Resurrection
- A creature's own random rise for players with dragon points or extra hit points is applied before the module's
  numbers, as in the original, so the result for those players is not a round multiple of the creature's listed stats.
- Other modules that change the creature in the same hook may run before or after this one, in the game's usual
  module order.

## Original
The unconverted module and its documentation: [`classic-lotgd/forestprefs.php`](../../classic-lotgd/forestprefs.php),
[`docs/modules/forestprefs.md`](../../docs/modules/forestprefs.md).
