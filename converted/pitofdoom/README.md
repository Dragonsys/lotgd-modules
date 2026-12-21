# Pit Of Doom?

`pitofdoom.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** Peter Corcoran - Spell Check by Lee Thomas

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player falls into a spiked pit. Two times in fifteen they die (losing 5% experience and all gold,
with a news line). Usually they land on a corpse: they may lose 10 hitpoints or be poisoned (attack and defense cut to
20-30% for 20-30 rounds, surviving the new day), then get five small chances to loot the body for gems, gold, a healing
potion, two forest turns or, only when the setting `lodgepoints` is above 0, a Hunter's Lodge card worth that many
donation points.

## Installing on Resurrection
1. Unzip `pitofdoom.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `pitofdoom.php` in `modules/` and this README in `docs/pitofdoom/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pitofdoom` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pitofdoom'` to `resurrection_bundled_modules()` and
   `'pitofdoom' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| lodgepoints | Hunters Lodge points the lodge prize gives (0 removes the prize) | int | 0 |

## Changes from the original
- Version raised from 1.2.1 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pitofdoom/pitofdoom.zip>). Nothing else changed from the tested 2.0.0.
- Version 2.0.2 fixes the loot roll and the Lodge card (issue #173). The roll picked `e_rand(1, count)` from a list that starts at 0, so "gems" could never be found and the top roll gave nothing; it now picks `e_rand(0, count - 1)`, so every prize in the list is reachable and no roll is empty. The Lodge card gave 50 real donation points from a common forest event; the new setting `lodgepoints` (default 0) removes the "lodge" prize from the list when it is 0, and when it is above 0 the card gives that many points and the text shows the number. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>`.
- The 5% experience loss on death is rounded to an integer (it was a float).

## Limits on Resurrection
- The optional "magical coin" loot needs the `coins` module, which Resurrection does not have; it is simply never
  offered.
- The Lodge card is off by default. If you set `lodgepoints` above 0 it adds that many real donation points from a
  common forest event; consider that before switching it on.
- As in the original, the 10-hitpoint toe wound can leave a living player at 0 or fewer hitpoints. Resurrection's
  forest then refuses fights until the player heals (1.1.2 let them fight on).

## Original
The unconverted module and its documentation: [`classic-lotgd/pitofdoom.php`](../../classic-lotgd/pitofdoom.php),
[`docs/modules/pitofdoom.md`](../../docs/modules/pitofdoom.md).
