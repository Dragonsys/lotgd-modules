# Configure Starting Equipment

`configstartingeq.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Torne

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets the admin change the names of the starting weapon and armor from the usual Fists and T-Shirt. New characters get
the configured names, and so do players after a dragon kill. Only the names change; attack, defence and values stay as
the core sets them. The original was released under CC BY-NC-SA 2.5; this conversion is released under CC BY-NC-SA 4.0.

## Installing on Resurrection
1. Unzip `configstartingeq.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `configstartingeq.php` in `modules/` and this README in `docs/configstartingeq/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `configstartingeq` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'configstartingeq'` to
   `resurrection_bundled_modules()` and `'configstartingeq' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| startingweapon | Weapon to start a new character with (up to 50 characters) | Fists |
| startingarmor | Armor to start a new character with (up to 50 characters) | T-Shirt |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/configstartingeq/configstartingeq.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- The new-character update binds the names and the account id as parameters (they were pasted into the SQL with
  `addslashes()`).
- The two settings are now `string,50` (they had no type): the weapon and armor columns hold 50 characters, and
  strict MariaDB refuses a longer name. The code also cuts a stored name to 50 characters.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/configstartingeq.php`](../../classic-lotgd/configstartingeq.php),
[`docs/modules/configstartingeq.md`](../../docs/modules/configstartingeq.md).
