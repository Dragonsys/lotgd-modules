# Damsel In Distress

`distress.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Joe Naylor and Matt Clift

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player finds a dead messenger carrying a plea for help and may storm Wyvern Keep, Castle Slaag or
Draco's Dungeon to rescue a princess (or a prince, for female characters), or ignore it. The castle is flavour only;
a 1-10 roll decides the result: a rescue with a random reward (gems, gold, +10% experience, charm, or a forest fight
and a full heal), a lonely troll, an old hag, a clumsy fop, death, a retreat with most hit points lost, or a fine of
all gold on hand.

## Installing on Resurrection
1. Unzip `distress.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `distress.php` in `modules/` and this README in `docs/distress/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `distress` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'distress'` to `resurrection_bundled_modules()` and
   `'distress' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/distress/distress.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Added a `default` to the castle `switch`, so an `op` other than 1, 2, 3 or `no` (only possible from a hand-made
  address) uses Wyvern Keep instead of reading an undefined `$loc` (a warning, fatal on Resurrection).
- Cast the experience gain and the reduced hit points to integers after `round()` (PHP 8 float-to-int deprecation).

## Limits on Resurrection
- None known. The choices stay GET links, as the bundled random events' do.

## Original
The unconverted module and its documentation: [`classic-lotgd/distress.php`](../../classic-lotgd/distress.php),
[`docs/modules/distress.md`](../../docs/modules/distress.md).
