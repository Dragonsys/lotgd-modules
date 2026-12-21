# Kick Player

`kick.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds a "Kick Player" link under Superuser in a player's bio for staff with user-editing rights. The link opens a page
that explains the action and asks for confirmation; confirming marks the player as logged off and, if the `lock`
setting is on, also locks their account.

## Installing on Resurrection
1. Unzip `kick.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `kick.php` in
   `modules/` and this README in `docs/kick/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `kick` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'kick'` to `resurrection_bundled_modules()` and
   `'kick' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| lock | Does kicking a player lock their account? | bool | 0 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/kick/kick.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- `kick_install()` read `$session` without `global` (an undefined variable, fatal on Resurrection); added `global $session`.
- The bio link now takes the account id from the `biostat` hook's arguments instead of the global `$target`, cast to an integer.
- The "Kick" confirmation is now a POST form with a one-use action token (`resurrection_content_form()` /
  `resurrection_consume_action()`) instead of a GET link, because it changes the database.
- The run page now checks `SU_EDIT_USERS` itself (`check_su_access()`); the original relied only on the bio link.
- The `UPDATE` uses a bound parameter for the account id instead of pasting it into the SQL.
- **Behaviour change (bug fix):** the original built `SET loggedin=0 AND locked=1`, which MySQL reads as
  `loggedin = (0 AND locked=1)`, so the `lock` setting never locked anything. It is now `SET loggedin=0, locked=1`, so
  with `lock` on the account really is locked.

## Limits on Resurrection
- Setting `loggedin=0` does not end the player's session; it only marks them offline (as in the original).
- The page still ends with a village link, though it is reached from a bio.

## Original
The unconverted module and its documentation: [`classic-lotgd/kick.php`](../../classic-lotgd/kick.php),
[`docs/modules/kick.md`](../../docs/modules/kick.md).
