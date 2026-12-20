# 12 year olds beat up players

`kids.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Sixf00t4, Converted by Lurch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event that punishes veteran players. Below `dks` dragon kills it is flavour text only. At or above, a gang of
12-year-olds with bats takes `minm`–`maxm` maximum hitpoints for good, unless that would take maximum hitpoints below
10 × level; then, if `hit` is on, they take `minh`–`maxh` current hitpoints instead and can kill the player (sent to
the Shades, gold kept, no news line).

## Installing on Resurrection
1. Unzip `kids.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `kids.php` in
   `modules/` and this README in `docs/kids/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `kids` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'kids'` to `resurrection_bundled_modules()` and
   `'kids' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| dks | int | Dragon kills until players get beaten up | 6 |
| minm | int | Fewest maximum hitpoints lost | 1 |
| maxm | int | Most maximum hitpoints lost | 5 |
| hit | bool | Take current hitpoints if the player does not have enough maximum hitpoints | 1 |
| minh | int | Fewest hitpoints lost | 10 |
| maxh | int | Most hitpoints lost | 25 |

No player preferences.

## Changes from the original
- Version raised from 20070420 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/kids/kids.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Sixf00t4, Converted by Lurch".
- The settings are read as integers and the hitpoint losses are cast to integers (`e_rand()` can return a float).
- The death branch loads `lib/villagenav.php` before calling `villagenav()`, so the Shades link never depends on
  another file having loaded it.

## Limits on Resurrection
- As in the original, there is no daily limit and the event weight is 100, so veterans can lose maximum hitpoints
  again and again. The loss can never take maximum hitpoints below 10 × level, so the unsigned column is never at risk.

## Original
The unconverted module and its documentation: [`classic-lotgd/kids.php`](../../classic-lotgd/kids.php),
[`docs/modules/kids.md`](../../docs/modules/kids.md).
