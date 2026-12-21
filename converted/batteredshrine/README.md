# Battered Shrine

`batteredshrine.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event at a shrine a dragon has wrecked. The knight there asks for a gem (or more, by setting); if the player
gives it, one of three squire archers joins them as an attack buff (x1.2) for 16, 14 or 12 rounds. Refusing, or not
having the gems, changes nothing. The module counts how many times each player donated.

## Installing on Resurrection
1. Unzip `batteredshrine.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `batteredshrine.php` in `modules/` and this README in `docs/batteredshrine/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `batteredshrine` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'batteredshrine'` to
   `resurrection_bundled_modules()` and `'batteredshrine' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| gemcost | Cost in gems to get a squire (1-25) | 1 |

| Preference | Description | Default |
|---|---|---|
| totalgems | Total times the player gave gems | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/batteredshrine/batteredshrine.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The gem cost setting is cast to an integer before it is compared and subtracted.
- Removed the empty global functions `richard_run()`, `henry_run()` and `patrick_run()`: nothing calls them, and they
  would stop the game with a "cannot redeclare" error if any other module defined a function of the same name.

## Limits on Resurrection
- `totalgems` still counts donations, not gems, when `gemcost` is above 1 (as in the original).

## Original
The unconverted module and its documentation: [`classic-lotgd/batteredshrine.php`](../../classic-lotgd/batteredshrine.php),
[`docs/modules/batteredshrine.md`](../../docs/modules/batteredshrine.md).
