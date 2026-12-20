# Stonehenge

`stonehenge.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Colin Harvie, updates by JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
The classic forest special: the player finds a stone circle and may step into it for an unpredictable result. Of 22
rolls: death (3, one of which also takes all gold), +10% experience (3), 1-4 gems (4), +4 charm (3), a full heal (5),
1 to `maxhp` extra maximum hitpoints (2) or the loss of up to 5 forest fights (2). The extra maximum hitpoints are
kept across dragon kills when `carrydk` is on and the globalhp module (if active) does not turn carrying off.

## Installing on Resurrection
1. Unzip `stonehenge.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `stonehenge.php` in `modules/` and this README in `docs/stonehenge/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `stonehenge` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'stonehenge'` to `resurrection_bundled_modules()` and
   `'stonehenge' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| maxhp | range 1-5 | How many hitpoints can Stonehenge give? | 3 |
| carrydk | bool | Do max hitpoints gained carry across DKs? | Yes |

| Preference | Type | Description | Default |
|---|---|---|---|
| extrahps | int | How many extra hitpoints has the user gained? | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/stonehenge/stonehenge.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Colin Harvie, updates by JT Traub".
- The `extrahps` preference and `maxhp` setting are read as integers (an unset preference is `''`, and `''` in
  arithmetic is a TypeError in PHP 8; this would have stopped the first stamina reward and every dragon kill's
  `hprecalc`).
- The experience lost on death (5% or 10%) and the 10% experience gain are rounded to whole numbers, and the gem
  reward is an integer (PHP 8 float-to-int deprecations).

## Limits on Resurrection
- The `globalhp` module it checks is not in Resurrection; without it only this module's `carrydk` setting counts.
- The preferences section title still reads "Fairy Forest Event User Preferences", as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/stonehenge.php`](../../classic-lotgd/stonehenge.php),
[`docs/modules/stonehenge.md`](../../docs/modules/stonehenge.md).
