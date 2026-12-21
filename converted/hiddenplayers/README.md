# Hidden Players

`hiddenplayers.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Sixf00t4 - edit from XChrisX's onlinelist

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Replaces the "Characters Online" list on the login (home) page so that chosen accounts, such as staff, are left out
of it. It lists logged-in, unlocked accounts active within the login timeout, highest level first, skipping anyone
whose `hidden` preference is set. Admins mark accounts as hidden in the Accounts editor (module preferences).

## Installing on Resurrection
1. Unzip `hiddenplayers.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `hiddenplayers.php` in `modules/` and this README in `docs/hiddenplayers/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `hiddenplayers` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'hiddenplayers'` to `resurrection_bundled_modules()` and
   `'hiddenplayers' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

| Preference | Description | Default |
|---|---|---|
| hidden | Is user hidden? (bool) | 0 |

## Changes from the original
- Version raised from 20050509 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/hiddenplayers/hiddenplayers.zip>). Nothing else changed from the tested 2.0.
- Replaced the short open tag `<?` with `<?php`, added the entry guard and removed the closing `?>`.
- Removed `define("ALLOW_ANONYMOUS", true)` from the hook: it did nothing useful, and on a page that already defines
  the constant (the home page does) it raised a warning, which is fatal on Resurrection.
- Initialised `$onlinecount_players` to 0 (it was read undefined, a warning).
- The login-timeout cut-off date is now a bound parameter instead of being written into the SQL text; the timeout
  setting is cast to an integer.
- Removed two unused variables holding table names.

## Limits on Resurrection
- As in the original, the heading "Characters Online (N Player)" counts every online account, hidden ones included,
  so the number can give hidden players away; only the count the game stores (`OnlineCount`) leaves them out. This was
  kept unchanged.
- The game caches the list (`charlisthomepage`), so a change to someone's `hidden` preference shows once that cache
  is refreshed, as in 1.1.2.
- One preference lookup per online player, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/hiddenplayers.php`](../../classic-lotgd/hiddenplayers.php),
[`docs/modules/hiddenplayers.md`](../../docs/modules/hiddenplayers.md).
