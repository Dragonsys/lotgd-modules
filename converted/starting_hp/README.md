# Starting HP

`starting_hp.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Gary Hartzell, Special Thanks to Dave S and Shadow Raven

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Caps a player's maximum hit points after a dragon kill. With `perdk` above 0, max HP is capped at `perdk` times the
player's dragon kills; with `overall` above 0, it is capped at `overall`. It then asks the `hprecalc` hook again, sets
max HP from the result and fully heals the player.

## Installing on Resurrection
1. Unzip `starting_hp.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `starting_hp.php` in `modules/`, the `starting_hp/` folder in `modules/` and this README in `docs/starting_hp/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `starting_hp` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'starting_hp'` to `resurrection_bundled_modules()` and
   `'starting_hp' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| perdk | Max HP a player can start with per dragon kill (-1 = no limit) | int | -1 |
| overall | Max HP a player can start with regardless of dragon kills (-1 = no limit) | int | -1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/starting_hp/starting_hp.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Removed the `<br>` from the author text (author text is shown escaped).
- `$dkpoints` was never set (a PHP 8 warning, fatal here); it is now set to 0, which is what the original used.
  Behaviour unchanged.
- Cast the settings and dragon kills to integers before arithmetic, and the recalculated max HP to an integer.
- The recalculated max HP is kept at 0 or more (`max(0, ...)`): `maxhitpoints` is unsigned and strict MariaDB refuses a
  negative value. In practice the value is never negative.
- `starting_hp/readme.txt` is copied unchanged (its install steps are 1.1.2's; follow the steps above instead).

## Limits on Resurrection
- As in the original, calling `hprecalc` a second time lets modules that change HP in that hook apply their change
  again. The bundled Fairy and Cedrik's potions modules answer it: with their `carrydk` setting off they subtract their
  extra HP from `extra` a second time (their pref is already 0 by then, so in practice they subtract 0).

## Original
The unconverted module and its documentation: [`classic-lotgd/starting_hp.php`](../../classic-lotgd/starting_hp.php),
[`classic-lotgd/starting_hp/`](../../classic-lotgd/starting_hp/), [`docs/modules/starting_hp.md`](../../docs/modules/starting_hp.md).
