# Azrael the Spook

`azrael.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Halloween trick-or-treat random event in the configured village: a child in a sheet asks for a treat. Paying 1 gold gives the "Feelgood Vibes" attack buff (x1.03 for 60 rounds, kept over the new day). A trick is a roll of 1 to 5: a stench that costs 2 charm but gives the "Trickery Stench" defence buff (x1.03, 60 rounds), a paralysis and robbery of 3 gold per level and a few gems, or a "BOO!" that costs 1 charm. Ignoring the child costs 1 charm and 20% of the current hitpoints.

## Installing on Resurrection
1. Unzip `azrael.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `azrael.php` in
   `modules/` and this README in `docs/azrael/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `azrael` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'azrael'` to `resurrection_bundled_modules()` and
   `'azrael' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| azraelloc | Where Azrael appears (village name) | the game's village name |

Preferences: none.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/azrael/azrael.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing tag.
- The `location` setting type is not supported, so `azraelloc` is a text setting that defaults to the village name. The `changesetting` hook still moves it when the village is renamed.
- The chance was worked out by a function on every draw (100 in the village of `azraelloc`, 0 elsewhere), which Resurrection refuses. The event is registered with a plain chance of 100 and a `collect-events` hook sets it to 0 outside that village. An event the administrator set to 0 stays off.
- Charm, gold and gems never go below 0, and the 20% hitpoint loss is rounded to a whole number.
- When the player has no gold the treat choice shows the choices again instead of charging a gold they do not have.
- When the robbery finds nothing to take, the child grunts in disgust.
- The Ghost Town line is shown only when the `ghosttown` module is active.

## Limits on Resurrection
- The `ghosttown` module is not part of Resurrection, so its extra line never shows.
- The treat, trick and ignore choices are GET links, as the game's own random events use.

## Original
The unconverted module and its documentation: [`classic-lotgd/azrael.php`](../../classic-lotgd/azrael.php),
[`docs/modules/azrael.md`](../../docs/modules/azrael.md).
