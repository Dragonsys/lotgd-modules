# Moons

`moons.php` · **Category:** General · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A flavour module that tracks up to three moons, each with its own lunar cycle. Each game day every active moon moves one
day along its cycle; players see the moons' phases at their new day and in the village and forest descriptions
(no moons are shown in the dwarven village, which is underground). Other modules can react to the `moon-cyclechange`
hook it fires, or read its settings.

## Installing on Resurrection
1. Unzip `moons.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `moons.php` in
   `modules/` and this README in `docs/moons/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `moons` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'moons'` to `resurrection_bundled_modules()` and
   `'moons' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| moon1 | Is the first moon active | Yes |
| moon1name | Name of the first moon | Vordus |
| moon1cycle | Days in the first moon's cycle (10–60) | 23 |
| moon1place | Place in cycle (1–60) | random on install |
| moon2 | Is the second moon active | No |
| moon2name | Name of the second moon | Erela |
| moon2cycle | Days in the second moon's cycle (10–60) | 43 |
| moon2place | Place in cycle (1–60) | random on install |
| moon3 | Is the third moon active | No |
| moon3name | Name of the third moon | Lurani |
| moon3cycle | Days in the third moon's cycle (10–60) | 37 |
| moon3place | Place in cycle (1–60) | random on install |
| placed | Shown only: whether the install has placed the moons | (set by the install) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/moons/moons.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The three `moonNplace` settings had an empty default, which does not fit their `range` type; the default is now 1.
  The game stores that default before the module's install runs, so a stored place cannot show whether the moons were
  placed: a view-only `placed` setting (no default) is set once the install has put each moon at a random point in its
  cycle, and a reinstall keeps the current places. (The conversion first checked `moon1place`, which never fired, so
  every moon started new.)
- Places and cycles are read as integers before they are incremented, compared or passed to `e_rand()` (`''` in
  arithmetic is a TypeError on PHP 8, and incrementing `''` is deprecated); moon names are passed as strings.
- The player's location is read with `?? ''` when checking for the dwarven village.

## Limits on Resurrection
- The `journey-desc` hook (the World Map's travel description) never fires on Resurrection, which has no World Map;
  the registration is kept because it is harmless.
- The moons advance in the game's daily maintenance (`newday-runonce`, run by `cron.php`), once per game day.
- The `moon-cyclechange` hook it fires is only useful to other modules that listen for it (such as `caravan`, which
  Resurrection does not have).

## Original
The unconverted module and its documentation: [`classic-lotgd/moons.php`](../../classic-lotgd/moons.php),
[`docs/modules/moons.md`](../../docs/modules/moons.md).
