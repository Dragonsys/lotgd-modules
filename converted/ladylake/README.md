# LadyLake

`ladylake.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Excalibur & Strider of OGSI / Legendgard

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event at a sacred lake. The player can gaze at their reflection, which tells them their charm and may raise
or lower it, or toss in a gold coin (costing the coin and a forest fight) for a gem, a 4-round double-attack buff, a
visit from the elf thief LoneStrider (Elf players gain charm, others may lose 1–4 gems) or a 3-round swarm of biting
faeries. Leaving costs a forest fight.

## Installing on Resurrection
1. Unzip `ladylake.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `ladylake.php` in `modules/` and this README in `docs/ladylake/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `ladylake` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'ladylake'` to `resurrection_bundled_modules()` and
   `'ladylake' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.03 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ladylake/ladylake.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Removed the `<br>` from the author text (author text is shown escaped).
- The forest fight a coin toss costs (with or without gold) never takes turns below 0: `turns` is unsigned and strict
  MariaDB refuses -1, which killed the page. This is what 1.1.2 on non-strict MySQL stored anyway. ("Return to
  Forest" already checked for a turn left.)
- The faerie swarm's damage bonus (`round(dragonkills × 0.1)`) is cast to an integer.
- **Bug fix (changes the debug log only):** `debuglog("lost %s gems at the pool",$gemloss)` passed the gem count as the
  log's target account, so the entry read a literal "%s" and was filed against account 1–4. It now logs
  "lost N gems at the pool" against the player.

## Limits on Resurrection
- LoneStrider's kinder branch checks for the race "Elf", which the bundled `raceelf` module uses, so it works here.
- The module documentation notes that "Return to Forest" with 0 turns left kept the player in the event. On
  Resurrection the event adds no link there, so the game clears it and shows the forest, as it does after every other
  final choice.
- The faerie swarm buff's translation schema is `modules-ladylake` (a typo for `module-ladylake`); it is left as is,
  since it only affects which translation namespace the buff's text is looked up in.

## Original
The unconverted module and its documentation: [`classic-lotgd/ladylake.php`](../../classic-lotgd/ladylake.php),
[`docs/modules/ladylake.md`](../../docs/modules/ladylake.md).
