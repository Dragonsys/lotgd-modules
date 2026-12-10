# Bloodlust

`rbufftroll.php` · **Category:** Racial Buff · **Version:** 2.0 · **Author:** Jason Tomlinson

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
A racial bonus for PvP fighters: players of the chosen race (Troll by default) gain 1 attack for every few PvP kills
(3 by default). The bonus is worked out again each time they enter the village, and a "Bloodlust (+n Attack)" buff
shows how much they have.

Needs **PK Tracking** (`pktrack`), which counts the kills.

## Installing on Resurrection
Install and activate **PK Tracking** (`pktrack`) first.

1. Copy `rbufftroll.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'rbufftroll'` to `resurrection_bundled_modules()` and
   `'rbufftroll' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| pksperattgained | PvP kills needed for each attack point | 3 |
| availablerace1 | Race that gets the bonus (as the race module stores it, e.g. `Troll`) | Troll |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Added the entry guard.
- Declares that it needs `pktrack`, so the game won't install it alone.
- **Attack no longer drifts.** A dragon kill resets attack, which already removes the bonus; the module now forgets
  the bonus at the dragon kill too, so the next village visit no longer takes it off a second time.
- A player who stops being the chosen race has the bonus taken back off and the buff removed.
- A kills-per-point setting of 0 no longer divides by zero, and attack can't go below 0.
- The race setting is a text setting (it was declared as a number), and the buff uses a whole number of rounds.
