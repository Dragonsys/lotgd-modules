# Alternative Sorting

`onlinelist.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Christian Rutsch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Replaces the "Characters Online" list on the login (home) page with two groups: the online staff first, then the
online players, each with a count in its heading and sorted by level (staff by their superuser value first). Staff
are any unlocked, logged-in account with a superuser flag; players are all other unlocked, logged-in accounts seen
within the login timeout. A group with nobody in it shows "None". The total count is passed back to the game, which
stores it as the online count.

## Installing on Resurrection
1. Unzip `onlinelist.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `onlinelist.php` in `modules/` and this README in `docs/onlinelist/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `onlinelist` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'onlinelist'` to `resurrection_bundled_modules()` and
   `'onlinelist' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/onlinelist/onlinelist.zip>). Nothing else changed from the tested 2.0.
- Replaced the short open tag `<?` with `<?php`, added the entry guard and removed the closing `?>`.
- Removed `define("ALLOW_ANONYMOUS",true)` from the hook: it did nothing useful there, and on a page that already
  defines the constant (the home page does) it raised a warning, which is fatal on Resurrection.
- Initialised `$onlinecount_mods` and `$onlinecount_players` to 0 (they were read undefined, a warning); they now count
  the names shown, since each name is first checked against the hidden preference below.
- **New: respects `hiddenplayers`.** When the `hiddenplayers` module is active, accounts it hides are left out of both
  groups (see Limits).
- The login-timeout cut-off date is now a bound parameter in both queries instead of being written into the SQL text,
  and the timeout setting is cast to an integer.

## Limits on Resurrection
- **Works with `hiddenplayers`.** Both modules take over the `onlinecharlist` hook and build the whole list themselves, and
  the game runs hooks in alphabetical order of module name, so with both active this module's list is the one shown. To
  keep the hidden-players feature working, when `hiddenplayers` is active this module leaves out every account whose
  `hidden` preference of `hiddenplayers` is set (staff and players alike), using that module's own preference. The
  headings and the count the game stores then count only the accounts shown, so hidden players are not given away by a
  number. With `hiddenplayers` inactive nothing is left out. The two modules can therefore be active together, but the
  list is this module's (staff group and player group).
- Any superuser flag, even a minor editor right, puts an account in the staff group (as in the original).
- The game may keep the list in its data cache (`charlisthomepage`), so a change shows once the cache is refreshed.

## Original
The unconverted module and its documentation: [`classic-lotgd/onlinelist.php`](../../classic-lotgd/onlinelist.php),
[`docs/modules/onlinelist.md`](../../docs/modules/onlinelist.md).
