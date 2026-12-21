# Registration Date

`regdate.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Sixf00t4, and CortalUX.

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Records the date and time each new character is created and shows them in the bio ("Registration Date" and
"Registration Time"). Characters that existed before the module was installed show "Unknown". The admin can allow the
dates in bios for everyone (`allowBio`) or only for staff with the "gives YoM warning" privileges (`allowAdmin`). A
player can switch the rows off for themselves on the Preferences page.

## Installing on Resurrection
1. Unzip `regdate.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `regdate.php`
   in `modules/`, the `regdate/` folder in `modules/` and this README in `docs/regdate/`. The `regdate/` folder holds
   only a `readme.txt`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `regdate` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'regdate'` to `resurrection_bundled_modules()` and
   `'regdate' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Meaning | Default |
|---|---|---|
| `allowBio` | Allow users to see registration dates in bios | Yes |
| `allowAdmin` | Allow admin to see registration dates in bios (overrides the user setting for admin) | Yes |
| `numInacc` | The highest account id that existed at install (hidden; set by the install) | 0 |

Player preferences: `check_show` (show registration dates in bios, Yes by default, on the Preferences page),
`regdate` and `regtime` (view only: the stored date `d-m-Y` and time `H:i:s`).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/regdate/regdate.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`; the `require_once("common.php")` at the top is gone (the game has
  loaded it already).
- **Sign-up.** The `process-create` hook looked the new account up by `global $shortname`, which Resurrection's sign-up
  page never sets, so it read `false` and stopped the page. The hook now takes the account id from its arguments.
- **Preference test.** `checkuserpref` used `$args['name']="check_show"` (an assignment, so the test was always true and
  changed the argument); it now compares with `==`.
- **Missing dates.** A stored date or time that is empty, blank or `0` shows "Unknown", like an account from before the
  module, instead of an empty row. The install reads the highest account id and the user count without assuming a row.
- The admin setting's label lost its colour codes (a setting label must not use them) and the author text lost its
  colour codes. Dates are written with `date()` in the server's time zone, as before.
- The `vertxtloc` line (the version-check address, not used here) is kept as a comment. The support file
  `regdate/readme.txt` is copied unchanged.

## Limits on Resurrection
- `check_show` is the preference of the player who views the bio, not of the player viewed (as in the original), so a
  player cannot hide their own date from others, only choose not to see the dates.
- Characters that exist when the module is installed are always shown as "Unknown", whatever they log in with later.

## Original
The unconverted module and its documentation: [`classic-lotgd/regdate.php`](../../classic-lotgd/regdate.php),
[`classic-lotgd/regdate/`](../../classic-lotgd/regdate/), [`docs/modules/regdate.md`](../../docs/modules/regdate.md).
