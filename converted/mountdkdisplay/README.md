# Mount DK and ID Display for Mount Editor

`mountdkdisplay.php` · **Category:** Mounts · **Version:** 2.0.1 · **Author:** Iori and Kickme

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a mount's dragon-kill requirement ("DK", its `mountdkcost`) and its database ID ("ID") to the Features column of
the mount editor's list, each controlled by a setting.

## Installing on Resurrection
1. Unzip `mountdkdisplay.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `mountdkdisplay.php` in `modules/` and this README in `docs/mountdkdisplay/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mountdkdisplay` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'mountdkdisplay'` to
   `resurrection_bundled_modules()` and `'mountdkdisplay' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| booldk | Display Mount DK requirement? | bool | Yes |
| boolid | Display Mount ID? | bool | Yes |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mountdkdisplay/mountdkdisplay.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- A mount `getmount()` cannot find (it returns an empty array) no longer reads missing keys (PHP 8 warning, fatal
  here); its DK and ID show empty.

## Limits on Resurrection
- On Resurrection the `mountfeatures` hook fires only in the staff mount editor (`mounts.php`), so players never see
  these entries.
- `getmount()` is called twice per mount when both settings are on, as in the original (its result is cached).

## Original
The unconverted module and its documentation: [`classic-lotgd/mountdkdisplay.php`](../../classic-lotgd/mountdkdisplay.php),
[`docs/modules/mountdkdisplay.md`](../../docs/modules/mountdkdisplay.md).
