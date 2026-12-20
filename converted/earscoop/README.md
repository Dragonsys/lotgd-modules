# Ear Scoop

`earscoop.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Harry B and Kenny Chu

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event based on a Chinese fairy tale: a poor old woman offers her silver ear scoop for 10 gems. A player with
more than 10 gems pays and then either gains 250 forest fights (60%) or sells the scoop for 15 gems (40%). A player
without enough gems escorts her home instead and loses a forest fight. Giving her nothing costs a charm point.

## Installing on Resurrection
1. Unzip `earscoop.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `earscoop.php` in `modules/` and this README in `docs/earscoop/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `earscoop` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'earscoop'` to `resurrection_bundled_modules()` and
   `'earscoop' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/earscoop/earscoop.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- The forest fight lost escorting the woman home and the charm point lost by giving nothing keep `turns` and `charm` at 0 or more (`max(0, ...)`): both are unsigned and strict MariaDB refuses a negative value (1.1.2 on non-strict MySQL stored 0 too).

## Limits on Resurrection
- None known. Kept as in the original: the +250 forest fights reward is hard-coded (very generous), exactly 10 gems
  is not enough to pay (the check is `gems > 10`), and the "not enough gems" branch still costs a forest fight when the player has none left (turns now stay at 0).
  The choices stay GET links, as the bundled random events' do.

## Original
The unconverted module and its documentation: [`classic-lotgd/earscoop.php`](../../classic-lotgd/earscoop.php),
[`docs/modules/earscoop.md`](../../docs/modules/earscoop.md).
