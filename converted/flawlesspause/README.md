# Flawless Enemy Pause

`flawlesspause.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Denies the forest's extra turn for a flawless fight after a streak of 3 to 5 flawless victories, so players cannot
chain extra turns forever. Each victory where the foe did no damage adds one to a streak; any other victory resets it.
When a new forest fight starts and the streak has reached a random 3 to 5, a flawless win of that fight shows "Puh,
you need some time to rest after all these fights and receive NO extra turn." instead of the extra turn, and the streak
starts again. The streak is kept only in the player's session, so it resets when they log out.

## Installing on Resurrection
1. Unzip `flawlesspause.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `flawlesspause.php` in `modules/` and this README in `docs/flawlesspause/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `flawlesspause` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'flawlesspause'` to `resurrection_bundled_modules()` and
   `'flawlesspause' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/flawlesspause/flawlesspause.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Hook changed from `forestfight-start` to `buffbadguy`.** `forestfight-start` does not fire on Resurrection. The
  module now marks the forest creature itself as it is built (`buffbadguy`, when the player finds a foe) with the
  creature's own `denyflawless` text, which the forest's `forestvictory()` reads just as it read the fight's
  `denyflawless` option, and which the forest's stored fight accepts. The check (streak at least a random 3 to 5) and
  the reset are unchanged; in a fight with several foes only the first one built is marked, which is enough.
- The first flawless win incremented a streak that did not exist yet (an undefined key, which throws on PHP 8); the
  streak now starts from 0. `diddamage` is read with a default of 0, and the streak is compared as an integer.

## Limits on Resurrection
- It shares the session counter with Flawless Enemy Boost (`flawlessboost`), as in the original: with both active,
  each victory counts twice and the pause also resets the boost.
- The forest's own "evil doppleganger" (used when no creature of the right level exists) is not built through the
  `buffbadguy` hook, so its fight is never marked. In 1.1.2 `forestfight-start` fired for it too; with a streak due,
  the mark waits for the next ordinary creature.

## Original
The unconverted module and its documentation: [`classic-lotgd/flawlesspause.php`](../../classic-lotgd/flawlesspause.php),
[`docs/modules/flawlesspause.md`](../../docs/modules/flawlesspause.md).
