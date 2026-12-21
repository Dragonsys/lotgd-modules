# Smiythe the Smith

`smith.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A travelling blacksmith offers, for 1 gem, to try to improve the player's weapon or armor. A success adds " +1" to
the item (+1 damage or defense, +1 attack or defense, value x1.33); a failure adds " -1" (the reverse, value x0.75);
otherwise nothing happens and no gem is taken. An item already marked "+1" cannot be improved, and a "-1" item is
always repaired for a gem.

## Installing on Resurrection
1. Unzip `smith.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `smith.php` in
   `modules/` and this README in `docs/smith/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `smith` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'smith'` to `resurrection_bundled_modules()` and
   `'smith' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| improvechance | Chance for Smiythe to improve item | range 0-100 | 60 |
| damagechance | Chance for Smiythe to damage item | range 0-100 | 10 |

No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/smith/smith.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Event chances.** 1.1.2 registered computed chances (`is_module_active('cities')` ? ...), which Resurrection
  refuses. The forest event is now `return 100;` (the original's chance without Cities, which Resurrection does not
  have) and the travel event `return 100;` (never fires, see Limits).
- The `op` is now checked to be `armor` or `weapon` before it is used as an account field name (the doc's Notes); any
  other value ends the event.
- Item values after x1.33 / x0.75 are rounded to whole numbers (a float in an integer column is a PHP 8 deprecation,
  fatal here).
- A downgrade keeps attack/defense at 0 or more (unsigned columns on strict MariaDB).
- Adding " +1" or " -1" cuts the item name so it fits the 50-character weapon/armor column (strict MariaDB refuses a
  longer value); a colour code cut in half is dropped so no lone backtick is left.
- The settings are cast to integers and read with the module named; `op` is read as text; the `validatesettings`
  hook reads its values with defaults.

## Limits on Resurrection
- The `validatesettings` hook never fires on Resurrection, so the check that the two chances add up to 100 or less is
  not enforced when saving. If they add up to more, the damage chance is simply cut to what is left (as the code
  always did).
- The `travel` event is kept registered but never fires: travel events belong to the Cities module, which
  Resurrection does not have.
- As in the original, it does not check `wayofthehero` item levels.

## Original
The unconverted module and its documentation: [`classic-lotgd/smith.php`](../../classic-lotgd/smith.php),
[`docs/modules/smith.md`](../../docs/modules/smith.md).
