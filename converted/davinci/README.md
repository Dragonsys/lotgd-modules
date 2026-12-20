# DaVinci the Painter

`davinci.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Enhas

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small forest event: the painter DaVinci asks the player to sit for a portrait. Accepting costs 1 to `maxfflost`
forest fights (never below 0) and pays `level × random(charm + 40 … charm + 50)` gold, capped at `maxgold`.
Refusing does nothing.

## Installing on Resurrection
1. Unzip `davinci.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `davinci.php`
   in `modules/` and this README in `docs/davinci/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `davinci` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'davinci'` to `resurrection_bundled_modules()` and
   `'davinci' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| maxgold | Maximum amount of gold DaVinci can pay | int | 2000 |
| maxfflost | Maximum forest fights the player can lose | range 1-3 | 2 |

## Changes from the original
- Version raised from 1.02 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/davinci/davinci.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast both settings to integers (settings are strings).
- The payment keeps gold at 0 or more (`max(0, ...)`): a player with charm below −50 got a negative payment, and `gold` is unsigned, so strict MariaDB would refuse the save. Such a player now ends with 0 gold instead of negative gold (1.1.2 on non-strict MySQL stored 0 too).

## Limits on Resurrection
- None known. As in the original there is no daily limit, a player with charm below −50 loses gold (never below 0), and a
  player with no forest fights left is still paid. The choices stay GET links, as the bundled random events' do.

## Original
The unconverted module and its documentation: [`classic-lotgd/davinci.php`](../../classic-lotgd/davinci.php),
[`docs/modules/davinci.md`](../../docs/modules/davinci.md).
