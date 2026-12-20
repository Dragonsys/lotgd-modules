# Talk Ramius

`talktoram.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** Harry Balzitch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A graveyard event: the dead player sits on a bench with Ramius, chats about politics, sports and religion, and gains
5 grave fights and 20 to 75 favor. There are no choices, no daily limit and no cost.

## Installing on Resurrection
1. Unzip `talktoram.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `talktoram.php` in `modules/` and this README in `docs/talktoram/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `talktoram` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'talktoram'` to `resurrection_bundled_modules()` and
   `'talktoram' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/talktoram/talktoram.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.

## Limits on Resurrection
- The graveyard only runs events when the game's graveyard event chance is above 0.
- The text names "Ramius" directly; a server that renamed its death overlord (the `deathoverlord` setting) still
  sees "Ramius" here, as in 1.1.2.
- Favor is generous (resurrection costs 100 favor by default), as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/talktoram.php`](../../classic-lotgd/talktoram.php),
[`docs/modules/talktoram.md`](../../docs/modules/talktoram.md).
