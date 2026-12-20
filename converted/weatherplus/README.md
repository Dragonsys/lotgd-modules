# Weather Plus

`weatherplus.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Lightbringer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event modelled on Stonehenge: the weather goes wild and the player finds a staff with a button. Pressing it
rolls 1–22: lose a forest turn; a "Searing Heat", "Invigorating Mist", "Blood Rain" or "Ice Wall" buff for the next
few combat rounds; death by meteors (lose 10% experience); +1 to 5 permanent maximum hitpoints; or up to 5 forest
turns lost to a time stasis. Leaving it alone does nothing.

## Installing on Resurrection
1. Unzip `weatherplus.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `weatherplus.php` in `modules/` and this README in `docs/weatherplus/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `weatherplus` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'weatherplus'` to `resurrection_bundled_modules()` and
   `'weatherplus' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/weatherplus/weatherplus.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- Removed the `<br>` from the `credits` text (module info is shown escaped); it now reads "Based on Stonehenge by
  Colin Harvie; updates by JT Traub".
- **Bug fix that changes play:** the "Press the button" link sent `op=weatherplus`, but the outcome code only ran for
  `op=weatherplus2`, so in the original pressing the button did nothing ("All returns to normal") and none of the
  outcomes below could happen. The check now matches the link, so the outcomes the author wrote now happen,
  including the meteor death (5 chances in 22, about 23%). If you want the original's harmless behaviour, do not
  install this module.
- The 1-turn loss (outcomes 1–2) only happens while the player has a turn (strict MariaDB refuses a negative in the
  unsigned `turns` column).
- The 10% experience loss is rounded to an integer, as MySQL rounded the stored float.

## Limits on Resurrection
- The "Blood Rain" outcome gives a strong buff only to players whose race is `Vampire`; Resurrection has no vampire
  race, so everyone gets the weak version (attack and defense x0 for 4 rounds).
- The Ice Wall and Blood Rain buffs set multipliers to 0, so for those rounds the player cannot hit (as written).

## Original
The unconverted module and its documentation: [`classic-lotgd/weatherplus.php`](../../classic-lotgd/weatherplus.php),
[`docs/modules/weatherplus.md`](../../docs/modules/weatherplus.md).
