# Pit Of Doom?

`pitofdoom.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Peter Corcoran - Spell Check by Lee Thomas

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player falls into a spiked pit. Two times in fifteen they die (losing 5% experience and all gold,
with a news line). Usually they land on a corpse: they may lose 10 hitpoints or be poisoned (attack and defense cut to
20-30% for 20-30 rounds, surviving the new day), then get five small chances to loot the body for gold, a healing
potion, two forest turns or a Hunter's Lodge card worth 50 donation points.

## Installing on Resurrection
1. Copy `pitofdoom.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pitofdoom` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pitofdoom'` to `resurrection_bundled_modules()` and
   `'pitofdoom' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2.1 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pitofdoom/pitofdoom.zip>). Nothing else changed from the tested 2.0.0.
- Added the entry guard; dropped the closing `?>`.
- The loot roll picks `e_rand(1, count)` from a list that starts at 0, so its highest roll read a key that does not
  exist: a notice in 1.1.2, a fatal error on Resurrection. That missing entry now reads as an empty find, which is
  what 1.1.2 did (the player finds nothing for that roll). The distribution is unchanged: as in the original, the
  "gems" loot can never be picked.
- The 5% experience loss on death is rounded to an integer (it was a float).

## Limits on Resurrection
- The optional "magical coin" loot needs the `coins` module, which Resurrection does not have; it is simply never
  offered.
- As in the original, the Lodge card adds 50 real donation points from a common forest event; consider that before
  activating it.
- As in the original, the 10-hitpoint toe wound can leave a living player at 0 or fewer hitpoints. Resurrection's
  forest then refuses fights until the player heals (1.1.2 let them fight on).

## Original
The unconverted module and its documentation: [`modules/pitofdoom.php`](../../modules/pitofdoom.php),
[`docs/modules/pitofdoom.md`](../../docs/modules/pitofdoom.md).
