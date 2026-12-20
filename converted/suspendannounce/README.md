# Suspension Announce

`suspendannounce.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Oliver Brendel based on Server Maintenance Suspension by Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows a large red banner on every page: "The server will be suspended for maintenance shortly, please log out
immediately at a location you prefer." followed by "Reason: <reason>". Activate it shortly before maintenance and
deactivate it afterwards; it does not block anything itself. On the home and login pages, and for staff with Manage
Modules or Megauser rights, signed-in viewers also see extra text copied from the original suspension module.

## Installing on Resurrection
1. Unzip `suspendannounce.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `suspendannounce.php` in `modules/` and this README in `docs/suspendannounce/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `suspendannounce` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'suspendannounce'` to `resurrection_bundled_modules()` and
   `'suspendannounce' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| reason | Reason for the announce | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/suspendannounce/suspendannounce.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- `$_SERVER['SCRIPT_NAME']` is read with `?? ''` and the reason setting is cast to text (an unset value would be
  `null`).

## Limits on Resurrection
- The banner is printed from the `everyhit` hook, before the page's own text, so it shows at the very top of the
  content (as in 1.1.x). It also shows in popups such as mail, as in the original.
- The extra staff text speaks of the real suspension module ("deactivate the server suspension module"), not this one;
  it is kept as in the original.
- The reason is shown with colour codes; HTML in it is escaped.
- Test in a live game: set a reason, activate the module, and open the village and the login page.

## Original
The unconverted module and its documentation: [`classic-lotgd/suspendannounce.php`](../../classic-lotgd/suspendannounce.php),
[`docs/modules/suspendannounce.md`](../../docs/modules/suspendannounce.md).
