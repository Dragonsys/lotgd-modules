# Masked Bandit

`maskedbandit.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tiny forest event with no choices: a masked bandit snatches a random amount of gold (between `mingold` and
`maxgold`) from the player's pouch. If the player carries no more gold than the amount rolled, a shadow passes and
nothing happens. Thefts are written to the debug log.

## Installing on Resurrection
1. Copy `maskedbandit.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `maskedbandit` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'maskedbandit'` to `resurrection_bundled_modules()` and
   `'maskedbandit' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| mingold | range 10–90, step 10 | Minimum gold the bandit steals | 50 |
| maxgold | range 100–500, step 25 | Maximum gold the bandit steals | 200 |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/maskedbandit/maskedbandit.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- The settings are read as integers and the gold stolen is cast to an integer (`e_rand()` can return a float).

## Limits on Resurrection
- None known. Gold is only taken when the player has more than the amount rolled, so it never goes below 0.

## Original
The unconverted module and its documentation: [`classic-lotgd/maskedbandit.php`](../../classic-lotgd/maskedbandit.php),
[`docs/modules/maskedbandit.md`](../../docs/modules/maskedbandit.md).
