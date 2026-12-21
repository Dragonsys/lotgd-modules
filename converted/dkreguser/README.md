# DragonKills & Reg Users

`dkreguser.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Dragon89

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Prints up to two lines on the login (home) page: "There are a total of N Dragonkills to date." (or "There are no
Dragonkills in this realm.") and "There are a total of N registered players in the realm." Each line can be switched
off in the settings.

## Installing on Resurrection
1. Unzip `dkreguser.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dkreguser.php` in `modules/` and this README in `docs/dkreguser/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dkreguser` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dkreguser'` to `resurrection_bundled_modules()` and
   `'dkreguser' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| showdks | Show the dragon-kill total on the login page | 1 |
| showreg | Show the number of registered players on the login page | 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dkreguser/dkreguser.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **Bug fix (listed in the original's notes):** the table name `accounts` was written without the table prefix; both
  queries now use `db_prefix("accounts")`.
- The two totals are cast to whole numbers (an empty accounts table gave `NULL` to `number_format()`, a PHP 8.1
  deprecation).

## Limits on Resurrection
- **Overlap with `dksum`.** Both modules print the server-wide dragon-kill total on the login page. They do not
  interfere, but with both active the total appears twice (`dksum` in the admin's own wording and colour,
  `dkreguser` as a fixed sentence). `dkreguser` adds the count of registered players, which `dksum` does not; use
  `dkreguser` with "Show dragonkills" off to get the player count beside `dksum`'s line.
- The player count includes every account (staff, unvalidated accounts and so on).

## Original
The unconverted module and its documentation: [`classic-lotgd/dkreguser.php`](../../classic-lotgd/dkreguser.php),
[`docs/modules/dkreguser.md`](../../docs/modules/dkreguser.md).
