# Mystic Lake

`mysticsea.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Arvex

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player comes upon a mysterious lake and can go for a swim, skip a stone or look at the weeping
willows, each with random rewards or penalties. Swimming finds charm (60%) or a gem (10%), but 30% of swims drown the
player. Skipping a stone gives a forest fight (50%), 5% more experience (10%; a flat 45 at 100 experience or less) or
costs a forest fight (40%). The willows hit the player (50%), hide gold (40%) or a gem (10%). The player can also
leave. The text was translated from German.

## Installing on Resurrection
1. Unzip `mysticsea.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `mysticsea.php` in `modules/`, the `mysticsea/` folder in `modules/` and this README in `docs/mysticsea/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mysticsea` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mysticsea'` to `resurrection_bundled_modules()` and
   `'mysticsea' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.05 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mysticsea/mysticsea.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Translated every player-visible text (the page title, outputs, nav labels and the news line) and the module name
  ("Mystischer See" is now "Mystic Lake") from German into plain English, keeping the meaning, tone and colour codes.
  The files are saved as UTF-8 (the original was Latin-1). The op values in the links (`schwimm`, `stein`, `trauer`,
  `nichts`) are unchanged.
- The four outcome files the original included from `modules/arvex/mysticsea/` (`mysticsea_schwimm.php`,
  `mysticsea_stein.php`, `mysticsea_trauer.php`, `mysticsea_nichts.php`) are now functions in `mysticsea.php`
  (`mysticsea_swim()`, `mysticsea_stone()`, `mysticsea_willows()`, `mysticsea_nothing()`), with the same outcomes and
  odds. That folder lay outside the module's own folder and would have needed its own entry guards; the module is now
  one file plus its version history.
- Willow gold bug fixed (doc Notes): with more than 75 gold the text says you find a quarter of your gold, but the
  original added 1.25 times your gold (gold on hand became 2.25 times). It now adds the quarter it shows. With 75 gold
  or less it still adds level × 75.
- `mysticsea_runevent()` returned an undefined `$args` (a fatal warning on Resurrection); it now returns nothing, as
  the game ignores an event's return value.
- Drowning keeps 95% of the experience as a whole number (rounded, as 1.1.2's MySQL stored it) instead of a float;
  turns and hitpoints are set to 0 as before, so no unsigned field goes below 0.
- The 5% experience gain from a stone is shown and stored as a whole number (it was a float).
- The willow blow on a player with 10 hitpoints or less takes 2 charm only down to 0 (charm is unsigned; strict
  MariaDB refuses a negative value).
- The version history (`mysticsea/arvex/mysticsea/mysticsea_versionhistory.txt`) is kept in German, re-saved as UTF-8.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/mysticsea.php`](../../classic-lotgd/mysticsea.php),
[`classic-lotgd/mysticsea/`](../../classic-lotgd/mysticsea/), [`classic-lotgd/arvex/mysticsea/`](../../classic-lotgd/arvex/mysticsea/),
[`docs/modules/mysticsea.md`](../../docs/modules/mysticsea.md).
