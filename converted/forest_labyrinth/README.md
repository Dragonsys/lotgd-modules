# Forest Labyrinth

`forest_labyrinth.php` · **Category:** RPGSL · **Version:** 2.0.1 · **Author:** RPGSL and Joker

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event meant as a balancing tool. The player is caught in a maze and can only run back the way they came. If
their maximum hitpoints are above an allowed amount (dragon kills times `maxhpperdk` plus level times `hpperlevel`),
there is a chance they get lost and permanently lose a random part of the excess from both maximum and current
hitpoints, with a news line and a debug log entry. Otherwise they find the way out and nothing happens.

## Installing on Resurrection
1. Unzip `forest_labyrinth.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `forest_labyrinth.php` in `modules/`, the `forest_labyrinth/` folder in `modules/` and this README in
   `docs/forest_labyrinth/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `forest_labyrinth` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'forest_labyrinth'` to
   `resurrection_bundled_modules()` and `'forest_labyrinth' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxhpperdk | Maximum hit points allowed per dragon kill (int) | 20 |
| hpperlevel | Hit points added to the allowed amount per level (int) | 10 |
| maxpercentlost | Maximum percentage of the excess max HP lost (int) | 25 |
| lostchance | Percent chance the character gets lost when above the limit (int) | 25 |
| dkzero | Allow characters with 0 dragon kills to lose max hitpoints (bool) | 0 |

## Changes from the original
- Version raised from 1.02 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forest_labyrinth/forest_labyrinth.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Converted the file from Windows-1252 to UTF-8 (an en dash and a curly apostrophe in the story text were not valid
  UTF-8 and would have printed as nothing or garbage).
- **Behaviour fix:** the loss test was `roll <= lostchance && dkzero`, which never looked at the player's dragon kills,
  so with `dkzero` off (the default) nobody ever lost anything, and with it on everyone over the limit could. It is now
  `roll <= lostchance && (dragonkills > 0 || dkzero)`, as the setting's text describes. With default settings, players
  with dragon kills who are over the limit can now actually lose max hitpoints.
- Cast the settings to integers where they are used in arithmetic (a blank setting would be a TypeError in PHP 8), and
  the hitpoint loss to an integer (it came from `ceil()`, a float).
- The loss is capped at the player's maximum hitpoints, because `maxhitpoints` is unsigned on strict MariaDB. It can
  only reach that cap if `maxpercentlost` is set above 100.
- The support folder holds only the original `readme.txt`, copied unchanged (its install steps are for 1.1.2; use the
  ones above).

## Limits on Resurrection
- As in 1.1.2, current hitpoints can drop to 0 or below after the loss without the player being killed; the forest
  treats them as before.
- The install message always says "Updating": Resurrection records the module as installed before it runs the
  module's install function, so the original's `is_module_installed()` check is always true (cosmetic).

## Original
The unconverted module and its documentation: [`classic-lotgd/forest_labyrinth.php`](../../classic-lotgd/forest_labyrinth.php),
[`classic-lotgd/forest_labyrinth/`](../../classic-lotgd/forest_labyrinth/),
[`docs/modules/forest_labyrinth.md`](../../docs/modules/forest_labyrinth.md).
