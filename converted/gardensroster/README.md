# Gardens Roster

`gardensroster.php` · **Category:** Gardens · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows which signed-in players are in the gardens: "Looking around the Gardens you see..." followed by their names (the
viewer is shown as "Yourself"). Entering the gardens marks the player as there; visiting the village clears the mark.
Only players marked, signed in and active within the login timeout are listed; nothing is shown if nobody is there.

## Installing on Resurrection
1. Unzip `gardensroster.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gardensroster.php` in `modules/` and this README in `docs/gardensroster/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gardensroster` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gardensroster'` to `resurrection_bundled_modules()` and
   `'gardensroster' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
No module settings.

| Preference | Type | Description | Default |
|---|---|---|---|
| ingardens | bool | Is this user in the Gardens? | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gardensroster/gardensroster.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The roster query now binds its values (module name, preference name, value and the cut-off time) as `?` parameters
  instead of writing them into the SQL text. The cut-off time is computed the same way (now minus `LOGINTIMEOUT`
  seconds, 300 if the setting is missing). The preference value is compared as the text `'1'`, which is how
  `set_module_pref()` and the Accounts page store it.

## Limits on Resurrection
- As in the original, the mark is cleared only in the village, so a player who leaves the gardens another way stays
  listed until they visit the village or their login times out.

## Original
The unconverted module and its documentation: [`classic-lotgd/gardensroster.php`](../../classic-lotgd/gardensroster.php),
[`docs/modules/gardensroster.md`](../../docs/modules/gardensroster.md).
