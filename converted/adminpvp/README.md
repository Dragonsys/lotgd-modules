# Admin PvP Immunity

`adminpvp.php` · **Category:** PVP · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Makes the admin accounts you list immune to PvP. They are left off the PvP target list, and a player in the same town is told
that they sleep in a bed of crimson roses and cannot be attacked.

## Installing on Resurrection
1. Unzip `adminpvp.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `adminpvp.php` in `modules/` and this README in `docs/adminpvp/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `adminpvp` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'adminpvp'` to `resurrection_bundled_modules()` and
   `'adminpvp' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| who | Account IDs of the protected admins, separated by commas | empty (nobody is protected) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/adminpvp/adminpvp.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- The list is read safely: only whole numbers above 0 count, and anything else typed in it (text, minus signs, empty entries) is ignored.
  The setting is a text box that starts empty; the original set no default.
- The module also answers the game's `pvpadjust` hook, which the game asks when an attack starts. A protected player
  cannot be attacked even from a PvP page or form that was made before the list changed: the game refuses the attack and
  changes nothing. The original only hid the name from the list.
- Replaced `each()` (removed in PHP 8) with `foreach`, and made the reads of the target rows safe when a key is missing.

## Limits on Resurrection
- Both hooks (`pvpmodifytargets`, `pvpadjust`) are fired by the game's PvP page; no other attack is affected.
- The module protects the accounts you list, not "all staff"; add the IDs by hand.

## Original
The unconverted module and its documentation: [`classic-lotgd/adminpvp.php`](../../classic-lotgd/adminpvp.php),
[`docs/modules/adminpvp.md`](../../docs/modules/adminpvp.md).
