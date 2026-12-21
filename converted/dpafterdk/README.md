# DK DonationPoints

`dpafterdk.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Arvex

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives a random number of donation points (the points spent in the Hunter's Lodge) for every dragon kill, with bigger
amounts for veterans: 1 to `maxdp1` up to 10 dragon kills, 10 to `maxdp2` for 11 to 25, and 15 to `maxdp3` from 26 on.
The points are added to the player's lifetime donation total and a line on the dragon kill page says how many. The
text was translated from German.

## Installing on Resurrection
1. Unzip `dpafterdk.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dpafterdk.php` in `modules/`, the `dpafterdk/` folder in `modules/` and this README in `docs/dpafterdk/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dpafterdk` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dpafterdk'` to `resurrection_bundled_modules()` and
   `'dpafterdk' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxdp1 | Maximum points for up to and including 10 DKs (1-25) | 20 |
| maxdp2 | Maximum points for 11 to 25 DKs (10-50) | 35 |
| maxdp3 | Maximum points for more than 25 DKs (15-75, steps of 5) | 50 |

The minimum of each band is the lowest value its setting allows (1, 10, 15). No player preferences.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dpafterdk/dpafterdk.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Translated the dragon kill message and the settings' labels from German into plain English, keeping the meaning and
  colour codes. The file is saved as UTF-8 (the original was Latin-1). Setting keys are unchanged.
- The three include files the original loaded from `modules/arvex/dpafterdk/` (`dpafterdk_10.php`,
  `dpafterdk_11-25.php`, `dpafterdk_26.php`, one per band) are now one block in `dpafterdk_dohook()`, with the same
  bands, minimums and settings. That folder lay outside the module's own folder and would have needed its own entry
  guards.
- The settings and the dragon kill count are cast to whole numbers before use (`''` in arithmetic is a TypeError in
  PHP 8).
- The version history (`dpafterdk/arvex/dpafterdk/dpafterdk_versionhistory.txt`) is kept in German, re-saved as UTF-8.

## Limits on Resurrection
- Checked in Resurrection 1.1.0: the `accounts.donation` column (unsigned int) and the Hunter's Lodge (`lodge.php`)
  are there, `donation` survives the dragon kill reset and is saved from the session, and the `dragonkill` hook fires
  in `resurrection_dragon_complete()` (`lib/dragon_outcomes.php`) after the dragon kill count is raised, as in 1.1.2.
- The points go into `donation`, the same total staff grants add to, so the lodge cannot tell them apart from granted
  points (as in 1.1.2). Unlike the staff grant, they write no debug log line and fire no `donation` hook.

## Original
The unconverted module and its documentation: [`classic-lotgd/dpafterdk.php`](../../classic-lotgd/dpafterdk.php),
[`classic-lotgd/dpafterdk/`](../../classic-lotgd/dpafterdk/), [`classic-lotgd/arvex/dpafterdk/`](../../classic-lotgd/arvex/dpafterdk/),
[`docs/modules/dpafterdk.md`](../../docs/modules/dpafterdk.md).
