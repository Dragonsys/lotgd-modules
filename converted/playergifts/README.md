# Player Gifting Module

`playergifts.php` · **Category:** Donator Rewards · **Version:** 2.0.1 · **Author:** Talisman, based on Shannon Brown's addgems

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives every player a one-time gift of gems and/or gold with a message at their next new day, for example as a thank-you
after a donation drive. Each player is marked once gifted; players created later also get it. To run another gift
round, the `gotgift` preferences must be cleared (for example by reinstalling the module).

## Installing on Resurrection
1. Unzip `playergifts.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `playergifts.php` in `modules/` and this README in `docs/playergifts/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `playergifts` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'playergifts'` to `resurrection_bundled_modules()` and
   `'playergifts' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| gems | How many gems to give | int | 2 |
| gold | How much gold to give | int | 0 |
| message | Reason given to the player | text (up to 255 characters) | In recognition of players' donations to our server, we are happy to give each player a special gift! |

| Preference | Description | Type | Default |
|---|---|---|---|
| gotgift | Has the player received their gift yet? | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/playergifts/playergifts.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast the `gems` and `gold` settings to integers before comparing and adding them.

## Limits on Resurrection
- Kept as in the original: a hard-coded `gems += 2` runs in addition to the `gems` setting, so players get 2 more gems
  than configured (4 by default) while the message names only the setting's amount. Remove that line if you want the
  setting alone to count.
- The author text holds a `` `n `` line-break code, kept as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/playergifts.php`](../../classic-lotgd/playergifts.php),
[`docs/modules/playergifts.md`](../../docs/modules/playergifts.md).
