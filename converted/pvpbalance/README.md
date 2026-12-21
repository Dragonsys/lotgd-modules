# PvP Balancing based on DKs

`pvpbalance.php` · **Category:** PVP · **Version:** 2.0.1 · **Author:** Oliver Brendel, idea from XChrisX

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Keeps veterans from attacking much newer players, and optionally the other way round, by comparing dragon kills. A target
outside the allowed range is left off the PvP list, and a line names the ones sleeping in the player's town ("a young foe",
"a frightening foe"). The allowed range is a fixed number of dragon kills, widened by a percentage of the attacker's own kills.

## Installing on Resurrection
1. Unzip `pvpbalance.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `pvpbalance.php` in `modules/` and this README in `docs/pvpbalance/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pvpbalance` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pvpbalance'` to `resurrection_bundled_modules()` and
   `'pvpbalance' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| adjustment | A target may have this many dragon kills fewer than the attacker (1 to 100) | 5 |
| adjustmentup | A target may have this many dragon kills more than the attacker (1 to 100) | 10 |
| attacklower | The lower limit is active | 1 |
| attackhigher | The upper limit is active | 0 |
| relativedown | Also allow a percentage fewer kills than the attacker (the larger of the two applies) | 1 |
| relativitydown | The percentage for the lower side, rounded up (1 to 100) | 15 |
| relativeup | Also allow a percentage more kills than the attacker | 0 |
| relativityup | The percentage for the upper side, rounded up (1 to 100) | 15 |

## Changes from the original
- Version raised from 1.04 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pvpbalance/pvpbalance.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; replaced `each()` (removed in PHP 8) with `foreach`.
- The module also answers the game's `pvpadjust` hook, which the game asks when an attack starts. A target who is out of
  range is refused even from a PvP page or form made earlier (or after the attacker's dragon kills changed), and nothing is changed.
  The original only hid the name from the list.
- The "dare not to attack such a frightening foe" line printed the names of the too-strong players twice; it now prints them once.
- The limit is worked out in one place (`pvpbalance_limits()`), used by the list and by the attack check, so both always agree.
- The module name is passed to every setting read (the game would otherwise take the last module that ran), and the numbers are cast.

## Limits on Resurrection
- Only the game's PvP page uses the hooks.
- The notice only names players who sleep in the attacker's own town.

## Original
The unconverted module and its documentation: [`classic-lotgd/pvpbalance.php`](../../classic-lotgd/pvpbalance.php),
[`docs/modules/pvpbalance.md`](../../docs/modules/pvpbalance.md).
