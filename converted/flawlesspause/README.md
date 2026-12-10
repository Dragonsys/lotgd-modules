# Flawless Enemy Pause

`flawlesspause.php` · **Category:** Forest · **Version:** 2.0 · **Author:** Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Denies the forest's extra turn for a flawless fight after a streak of 3 to 5 flawless victories, so players cannot
chain extra turns forever. Each victory where the foe did no damage adds one to a streak; any other victory resets it.
When a new forest fight starts and the streak has reached a random 3 to 5, a flawless win of that fight shows "Puh,
you need some time to rest after all these fights and receive NO extra turn." instead of the extra turn, and the streak
starts again. The streak is kept only in the player's session, so it resets when they log out.

## Installing on Resurrection
1. Copy `flawlesspause.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'flawlesspause'` to `resurrection_bundled_modules()` and
   `'flawlesspause' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/flawlesspause.php`](../../modules/flawlesspause.php),
[`docs/modules/flawlesspause.md`](../../docs/modules/flawlesspause.md).
