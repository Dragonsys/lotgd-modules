# Flawless Enemy Boost

`flawlessboost.php` · **Category:** Forest · **Version:** 2.0 · **Author:** Oliver Brendel

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Makes forest creatures stronger the more flawless fights (no damage taken) a player wins in a row, to slow down
"perfect fight" farming. Each victory where the foe did no damage adds one to a streak; any other victory resets it.
When a forest creature is built, its attack and defense are multiplied by 1.15 to the power of the streak (three
flawless wins in a row: ×1.52). The streak is kept only in the player's session, so it resets when they log out.

## Installing on Resurrection
1. Copy `flawlessboost.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'flawlessboost'` to `resurrection_bundled_modules()` and
   `'flawlessboost' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/flawlessboost.php`](../../modules/flawlessboost.php),
[`docs/modules/flawlessboost.md`](../../docs/modules/flawlessboost.md).
