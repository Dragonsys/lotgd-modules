# Flawless Enemy Boost

`flawlessboost.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Makes forest creatures stronger the more flawless fights (no damage taken) a player wins in a row, to slow down
"perfect fight" farming. Each victory where the foe did no damage adds one to a streak; any other victory resets it.
When a forest creature is built, its attack and defense are multiplied by 1.15 to the power of the streak (three
flawless wins in a row: ×1.52). The streak is kept only in the player's session, so it resets when they log out.

## Installing on Resurrection
1. Unzip `flawlessboost.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `flawlessboost.php` in `modules/` and this README in `docs/flawlessboost/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `flawlessboost` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'flawlessboost'` to `resurrection_bundled_modules()` and
   `'flawlessboost' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/flawlessboost/flawlessboost.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The first flawless win incremented a streak that did not exist yet (an undefined key, which throws on PHP 8); the
  streak now starts from 0. `diddamage` is read with a default of 0.
- Removed `output_notl($creature['firstroundmessage'])`: `$creature` was never defined, so it printed nothing in 1.1.2
  and throws on PHP 8.

## Limits on Resurrection
- It shares the session counter with Flawless Enemy Pause (`flawlesspause`), as in the original: with both active,
  each victory counts twice and the pause also resets the boost.
- The forest's own "evil doppleganger" (used when no creature of the right level exists) is not built through the
  `buffbadguy` hook, so it is never boosted (as in 1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/flawlessboost.php`](../../classic-lotgd/flawlessboost.php),
[`docs/modules/flawlessboost.md`](../../docs/modules/flawlessboost.md).
