# Alternative Sorting

`onlinelist.php` · **Category:** Administrative · **Version:** 2.0 · **Author:** Christian Rutsch

**Conversion status:** 🚧 Converted - Not Tested (Resurrection Enhanced)

## What it does
Replaces the "Characters Online" list on the login (home) page with two groups: the online staff first, then the
online players, each with a count in its heading and sorted by level (staff by their superuser value first). Staff
are any unlocked, logged-in account with a superuser flag; players are all other unlocked, logged-in accounts seen
within the login timeout. A group with nobody in it shows "None". The total count is passed back to the game, which
stores it as the online count.

## Installing on Resurrection
1. Copy `onlinelist.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'onlinelist'` to `resurrection_bundled_modules()` and
   `'onlinelist' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/onlinelist.php`](../../modules/onlinelist.php),
[`docs/modules/onlinelist.md`](../../docs/modules/onlinelist.md).
