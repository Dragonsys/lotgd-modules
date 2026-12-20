# Additional Bioinfos

`additionalbioinfos.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Players can add extra details to their bio from an options page linked from Preferences: age, height, eye and hair colour (when the
admin allows physical stats) and an extra block of text (when the admin allows it). They show in the bio once the
player turns the display on. The options page shows the character limit, and text over it is cut to the limit when it is saved.

## Installing on Resurrection
1. Unzip `additionalbioinfos.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `additionalbioinfos.php` in `modules/` and this README in `docs/additionalbioinfos/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `additionalbioinfos` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'additionalbioinfos'` to
   `resurrection_bundled_modules()` and `'additionalbioinfos' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| charlimit | Max characters of extra text | 400 |
| physicalstats | Allow physical stats | Yes |
| additional | Allow additional text | Yes |

| Preference | Description | Default |
|---|---|---|
| showbioinfo | Show this info in the bio | 0 |
| additionalbioinfo | Additional bio text (textarea) | (empty) |
| age | Age, 0–120 (0 = not set) | 0 |
| height | Height in cm, 80–215 (80 = not set) | 120 |
| eyecolour | Eye colour (colour codes allowed) | (empty) |
| haircolour | Hair colour (colour codes allowed) | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/additionalbioinfos/additionalbioinfos.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The extra text is read as a string before `str_replace()`/`strlen()` (a player without it gave `null`, a PHP 8
  deprecation), and `charlimit` is cast to an integer before the arithmetic.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The player preferences lost their `user_` prefix
  (`user_showbioinfo` → `showbioinfo`, `user_additionalbioinfo` → `additionalbioinfo`, `user_age` → `age`, `user_height` → `height`, `user_eyecolour` → `eyecolour`, `user_haircolour` → `haircolour`) and moved to the module's own page, `runmodule.php?module=additionalbioinfos&op=options`: a POST form with a one-use
  action token, linked as "Additional bio information" under "Module Options" on Preferences. Installing or reinstalling the module
  moves each player's stored value to the new name.

## Limits on Resurrection
- A textarea preference holds at most 4096 bytes on Resurrection, so a `charlimit` above that has no effect (the
  settings note says up to 65000).
- The default height of 120 is above the "not set" value of 80, so a player who turns the display on shows
  "Height: 120 cm" until they change it (as in 1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/additionalbioinfos.php`](../../classic-lotgd/additionalbioinfos.php),
[`docs/modules/additionalbioinfos.md`](../../docs/modules/additionalbioinfos.md).
