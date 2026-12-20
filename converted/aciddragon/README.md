# Acid Dragon

`aciddragon.php` · **Category:** RPGSL · **Version:** 2.0.1 · **Author:** RPGSL

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event that works as a charm cap. A dragon lands in front of the player, who can only run. If the player's
charm is above their dragon kills times the allowed charm per kill, the dragon may spit acid, burning off a random part
of the excess charm (with a news line and a debug log entry); otherwise the player escapes unharmed. Players with no
dragon kills have a limit of 0.

## Installing on Resurrection
1. Unzip `aciddragon.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `aciddragon.php` in `modules/`, the `aciddragon/` folder in `modules/` and this README in `docs/aciddragon/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `aciddragon` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'aciddragon'` to `resurrection_bundled_modules()` and
   `'aciddragon' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxcharmperdk | Maximum charm allowed per dragon kill (int) | 30 |
| maxpercentlost | Maximum percentage of the excess charm lost (int) | 50 |
| acidchance | Percent chance the dragon spits acid when the player is over the limit (int) | 25 |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/aciddragon/aciddragon.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Cast the three settings to integers where they are used in arithmetic and comparisons (a blank setting would be a
  TypeError in PHP 8), and the charm loss to an integer (it came from `ceil()`, a float).
- The charm loss is capped at the player's current charm, because `charm` is an unsigned column on strict MariaDB.
  It can only reach that cap if `maxpercentlost` is set above 100, so normal play is unchanged.
- The support folder holds only the original `readme.txt`, copied unchanged (its install steps are for 1.1.2; use the
  ones above).

## Limits on Resurrection
- The install message checks for the misspelt module name `acidragon`, so it always says "Installing" (cosmetic, as in
  1.1.2).

## Original
The unconverted module and its documentation: [`classic-lotgd/aciddragon.php`](../../classic-lotgd/aciddragon.php),
[`classic-lotgd/aciddragon/`](../../classic-lotgd/aciddragon/), [`docs/modules/aciddragon.md`](../../docs/modules/aciddragon.md).
