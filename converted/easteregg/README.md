# Easter Egg

`easteregg.php` · **Category:** Forest Specials - Holiday · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event in which the player finds a brightly painted egg and may pick it up or leave it. During the configured
Easter window (`daystart` to `daystart` + `daylasts`) picking it up pays: 1 in 10 the egg breaks and holds `findgem`
gems, otherwise the Easter Bunny thanks the player with `mingold`–`maxgold` gold. Outside the window it is just a painted
egg. The event can turn up all year; only the reward is limited to the window.

## Installing on Resurrection
1. Unzip `easteregg.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `easteregg.php` in `modules/` and this README in `docs/easteregg/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `easteregg` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'easteregg'` to `resurrection_bundled_modules()` and
   `'easteregg' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| daystart | string | What day is Easter this year (a date and time such as `2006-04-16 00:00:00`) | 2006-04-16 00:00:00 |
| daylasts | string | How long the event lasts (such as `24 hours` or `2 days`) | 24 hours |
| mingold | range 5–100, step 5 | Min gold the Easter bunny pays | 25 |
| maxgold | range 25–500, step 25 | Max gold the Easter bunny pays | 100 |
| findgem | range 1–100, step 1 | Gems found on the rare (10%) outcome | 1 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/easteregg/easteregg.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- `daystart` was a `dayrange` setting and `daylasts` a `datelength` setting; Resurrection supports neither, and either
  would make the module unconfigurable. Both are now `string` settings with the same defaults, and their labels say
  what to type. They are read exactly as before (`strtotime()`).
- `mingold`, `maxgold` and `findgem` are read as integers, and the gold roll is an integer (an empty setting would
  otherwise be a PHP 8 TypeError in `e_rand()`, and `e_rand()` can return a float).
- If `daystart` cannot be read as a date, the egg simply has no reward (the original reached the same result by
  passing `false` on into `strtotime()`).

## Limits on Resurrection
- As in the original, the event fires all year at chance 100 and `daystart` must be set by hand each year; deactivate
  the module outside Easter if you do not want the empty egg showing up.

## Original
The unconverted module and its documentation: [`classic-lotgd/easteregg.php`](../../classic-lotgd/easteregg.php),
[`docs/modules/easteregg.md`](../../docs/modules/easteregg.md).
